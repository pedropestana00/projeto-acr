<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'Name' => 'Conjuntos de Jardim',
                'Description' => 'Mesas e cadeiras para refeições e convívio ao ar livre.',
            ],
            [
                'Name' => 'Espreguiçadeiras',
                'Description' => 'Espreguiçadeiras e camas de sol para relaxar junto à piscina.',
            ],
            [
                'Name' => 'Sofás e Lounge',
                'Description' => 'Sofás, poltronas e módulos de exterior para zonas de descanso.',
            ],
            [
                'Name' => 'Chapéus de Sol e Pergolas',
                'Description' => 'Soluções de sombra para pátios, esplanadas e jardins.',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['Name' => $category['Name']],
                $category
            );
        }
    }
}
