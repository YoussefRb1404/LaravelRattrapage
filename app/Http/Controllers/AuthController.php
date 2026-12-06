<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', 'in:consommateur,producteur'],
            'organization' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['role'] === 'producteur' && empty(trim((string) ($validated['organization'] ?? '')))) {
            return response()->json([
                'message' => 'Veuillez indiquer le nom de votre ferme ou entreprise.',
            ], 422);
        }

        $email = strtolower(trim($validated['email']));
        $localPart = Str::before($email, '@');
        $derivedName = ucfirst(str_replace(['.', '_'], ' ', $localPart));

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $derivedName,
                'role' => $validated['role'],
                'organization' => $validated['role'] === 'producteur' ? trim((string) $validated['organization']) : null,
                'password' => Hash::make(Str::random(24)),
            ]
        );

        // Keep role/organization synced if updated
        $user->role = $validated['role'];
        $user->organization = $validated['role'] === 'producteur'
            ? trim((string) ($validated['organization'] ?: $user->organization))
            : null;
        $user->save();

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'session' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'organization' => $user->organization,
            ],
        ]);
    }

    public function demo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:consommateur,producteur'],
        ]);

        $email = $validated['role'] === 'producteur'
            ? 'marc@ferme-val-vert.fr'
            : 'camille.laurent@exemple.fr';

        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $validated['role'] === 'producteur' ? 'Marc Delacroix' : 'Camille Laurent',
                'email' => $email,
                'role' => $validated['role'],
                'organization' => $validated['role'] === 'producteur' ? 'Ferme du Val Vert' : null,
                'password' => Hash::make('traceverte'),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'session' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'organization' => $user->organization,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'session' => $user ? [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'organization' => $user->organization,
            ] : null,
        ]);
    }
}
