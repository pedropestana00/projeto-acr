<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@exteriores.pt',
            'password' => Hash::make('admin'),
            'isAdmin' => true,
        ]);

        DB::table('users')->insert([
            'name' => 'cliente',
            'email' => 'cliente@exteriores.pt',
            'password' => Hash::make('cliente'),
        ]);
    }
}
