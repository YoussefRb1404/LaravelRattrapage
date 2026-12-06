<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@traceverte.fr');
        $adminPassword = env('ADMIN_PASSWORD', 'Change-Me-2026!');

        $admin = User::updateOrCreate(['email' => $adminEmail], [
            'name' => 'Administrateur TraceVerte',
            'organization' => null,
            'location' => null,
            'password' => Hash::make($adminPassword),
            'email_verified_at' => now(),
        ]);
        $admin->forceFill([
            'role' => Role::Admin,
            'is_approved' => true,
            'is_suspended' => false,
        ])->save();

        $producer = User::updateOrCreate(['email' => 'marc@ferme-val-vert.fr'], [
            'name' => 'Marc Delacroix',
            'organization' => 'Ferme du Val Vert',
            'location' => 'Drôme',
            'password' => Hash::make('traceverte'),
            'email_verified_at' => now(),
        ]);
        $producer->forceFill([
            'role' => Role::Producteur,
            'is_approved' => true,
            'is_suspended' => false,
        ])->save();

        $consumer = User::updateOrCreate(['email' => 'camille.laurent@exemple.fr'], [
            'name' => 'Camille Laurent',
            'organization' => null,
            'location' => null,
            'password' => Hash::make('traceverte'),
            'email_verified_at' => now(),
        ]);
        $consumer->forceFill([
            'role' => Role::Consommateur,
            'is_approved' => true,
            'is_suspended' => false,
        ])->save();

        $this->call([
            ProductPassportSeeder::class,
            ProduitSeeder::class,
        ]);
    }
}
