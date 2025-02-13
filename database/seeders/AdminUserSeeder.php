<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Aggiungo gli amministratori, evitando duplicati
        $admins = [
            [
                'name' => 'Manuela Giovinazzo',
                'email' => 'manuelama.giovinazzo@edu.unife.it',
            ],
            [
                'name' => 'Riccardo Palazzi',
                'email' => 'riccardo01.palazzi@edu.unife.it',
            ],
            [
                'name' => 'Huzaifa Ahmed',
                'email' => 'huzaifa.ahmed@edu.unife.it',
            ],
            [
                'name' => 'Giovanni Zerlotin',
                'email' => 'giovanni.zerlotin@edu.unife.it',
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']], // Chiave univoca
                [
                    'name' => $admin['name'],
                    'password' => bcrypt('password'), // Cambia la password per la produzione
                    'is_admin' => 1,
                ]
            );
        }
    }
}
