<?php

namespace App\Actions\Fortify;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
            'role' => ['required', Rule::in([Role::Consommateur->value, Role::Producteur->value])],
            'organization' => [Rule::requiredIf(($input['role'] ?? null) === Role::Producteur->value), 'nullable', 'string', 'max:255'],
            'location' => [Rule::requiredIf(($input['role'] ?? null) === Role::Producteur->value), 'nullable', 'string', 'max:255'],
        ])->validate();

        $role = Role::from($input['role']);

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'organization' => $role === Role::Producteur ? ($input['organization'] ?? null) : null,
            'location' => $role === Role::Producteur ? ($input['location'] ?? null) : null,
            'password' => Hash::make($input['password']),
        ]);

        $user->forceFill([
            'role' => $role,
            'is_approved' => $role !== Role::Producteur,
        ])->save();

        return $user;
    }
}
