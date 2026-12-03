<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  (ou  php artisan migrate:fresh --seed)
     * L'ordre compte : les livres ont besoin des catégories.
     */
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            LivreSeeder::class,
        ]);

        foreach ([
            ['Administrateur', 'admin@bibliotech.test', 'admin'],
            ['Bibliothécaire', 'bibliothecaire@bibliotech.test', 'bibliothecaire'],
            ['Adhérent', 'adherent@bibliotech.test', 'adherent'],
        ] as [$name, $email, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password'],
            );
            $user->forceFill(['role' => $role])->save();
        }
    }
}
