<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'marc@ferme-val-vert.fr'],
            [
                'name' => 'Marc Delacroix',
                'role' => 'producteur',
                'organization' => 'Ferme du Val Vert',
                'password' => Hash::make('traceverte'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'camille.laurent@exemple.fr'],
            [
                'name' => 'Camille Laurent',
                'role' => 'consommateur',
                'organization' => null,
                'password' => Hash::make('traceverte'),
            ]
        );

        $this->call([
            ProductPassportSeeder::class,
        ]);
    }
}
