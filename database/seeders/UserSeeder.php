<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Aggiungo gli amministratori
        User::create([
            'name' => 'Manuela Giovinazzo',
            'email' => 'manuelama.giovinazzo@edu.unife.it',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Riccardo Palazzi',
            'email' => 'riccardo01.palazzi@edu.unife.it',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Huzaifa Ahmed',
            'email' => 'huzaifa.ahmed@edu.unife.it',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Giovanni Zerlotin',
            'email' => 'giovanni.zerlotin@edu.unife.it',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

    }
}
