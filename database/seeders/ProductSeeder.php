<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'Name' => 'Conjunto Algarve Teca 6 Lugares',
                'Description' => 'Mesa extensível e 6 cadeiras em madeira de teca tratada para exterior.',
                'Material' => 'Madeira de Teca',
                'img' => '/img/1.jpg',
                'Cost' => 890.00,
                'owner_id' => 1,
                'category_id' => 1,
            ],
            [
                'Name' => 'Espreguiçadeira Solário Alumínio',
                'Description' => 'Estrutura em alumínio lacado com encosto reclinável em 5 posições.',
                'Material' => 'Alumínio e Textilene',
                'img' => '/img/2.jpg',
                'Cost' => 245.00,
                'owner_id' => 1,
                'category_id' => 2,
            ],
            [
                'Name' => 'Sofá de Jardim Rattan Sintético',
                'Description' => 'Sofá de 3 lugares com almofadas hidrófugas removíveis.',
                'Material' => 'Rattan Sintético',
                'img' => '/img/3.jpg',
                'Cost' => 620.00,
                'owner_id' => 1,
                'category_id' => 3,
            ],
            [
                'Name' => 'Chapéu de Sol Descentrado 3m',
                'Description' => 'Rotação 360 graus com base estável para pátios e esplanadas.',
                'Material' => 'Alumínio e Poliéster UV',
                'img' => '/img/4.jpg',
                'Cost' => 179.00,
                'owner_id' => 1,
                'category_id' => 4,
            ],

            // Conjuntos de Jardim
            [
                'Name' => 'Conjunto Douro Teca 4 Lugares',
                'Description' => 'Mesa compacta em teca e quatro cadeiras empilháveis, ideal para varandas.',
                'Material' => 'Madeira de Teca',
                'img' => '/img/5.jpg',
                'Cost' => 640.00,
                'owner_id' => 1,
                'category_id' => 1,
            ],
            [
                'Name' => 'Conjunto Madeira Rattan 8 Lugares',
                'Description' => 'Mesa ampla com oito cadeiras em rattan sintético e almofadas claras.',
                'Material' => 'Rattan Sintético e Alumínio',
                'img' => '/img/6.jpg',
                'Cost' => 1180.00,
                'owner_id' => 1,
                'category_id' => 1,
            ],
            [
                'Name' => 'Conjunto Alentejo Metal 4 Lugares',
                'Description' => 'Conjunto leve em metal lacado, resistente à corrosão e fácil de manter.',
                'Material' => 'Aço Lacado',
                'img' => '/img/7.jpg',
                'Cost' => 520.00,
                'owner_id' => 1,
                'category_id' => 1,
            ],
            [
                'Name' => 'Conjunto Minho Eucalipto 6 Lugares',
                'Description' => 'Mesa familiar em eucalipto com seis cadeiras de ripas naturais.',
                'Material' => 'Madeira de Eucalipto',
                'img' => '/img/8.jpg',
                'Cost' => 790.00,
                'owner_id' => 1,
                'category_id' => 1,
            ],

            // Espreguiçadeiras
            [
                'Name' => 'Espreguiçadeira Lisboa Teca',
                'Description' => 'Espreguiçadeira em teca com encosto ajustável e almofada em tom areia.',
                'Material' => 'Madeira de Teca',
                'img' => '/img/9.jpg',
                'Cost' => 320.00,
                'owner_id' => 1,
                'category_id' => 2,
            ],
            [
                'Name' => 'Espreguiçadeira Premium Rattan',
                'Description' => 'Modelo confortável em rattan sintético com almofada espessa removível.',
                'Material' => 'Rattan Sintético e Alumínio',
                'img' => '/img/10.jpg',
                'Cost' => 395.00,
                'owner_id' => 1,
                'category_id' => 2,
            ],
            [
                'Name' => 'Espreguiçadeira Compacta Alumínio',
                'Description' => 'Estrutura leve e dobrável, perfeita para piscinas e espaços pequenos.',
                'Material' => 'Alumínio e Textilene',
                'img' => '/img/11.jpg',
                'Cost' => 210.00,
                'owner_id' => 1,
                'category_id' => 2,
            ],
            [
                'Name' => 'Espreguiçadeira Gamma com Base',
                'Description' => 'Design contemporâneo com base estável e tecido resistente aos raios UV.',
                'Material' => 'Alumínio e Poliéster',
                'img' => '/img/12.jpg',
                'Cost' => 360.00,
                'owner_id' => 1,
                'category_id' => 2,
            ],

            // Sofás e Lounge
            [
                'Name' => 'Sofá Lounge Madeira Rattan',
                'Description' => 'Sofá baixo de linhas suaves com almofadas macias para relaxar ao ar livre.',
                'Material' => 'Rattan Sintético',
                'img' => '/img/13.jpg',
                'Cost' => 740.00,
                'owner_id' => 1,
                'category_id' => 3,
            ],
            [
                'Name' => 'Poltrona Algarve Teca',
                'Description' => 'Poltrona individual em teca com almofada confortável e braços largos.',
                'Material' => 'Madeira de Teca',
                'img' => '/img/14.jpg',
                'Cost' => 285.00,
                'owner_id' => 1,
                'category_id' => 3,
            ],
            [
                'Name' => 'Sofá Modular Sintético',
                'Description' => 'Módulos combináveis em rattan sintético cinzento com capas laváveis.',
                'Material' => 'Rattan Sintético',
                'img' => '/img/15.jpg',
                'Cost' => 890.00,
                'owner_id' => 1,
                'category_id' => 3,
            ],
            [
                'Name' => 'Daybed Lounge com Almofadas',
                'Description' => 'Cama de sol com estrutura leve e almofadas em tecido hidrófugo.',
                'Material' => 'Rattan e Alumínio',
                'img' => '/img/16.jpg',
                'Cost' => 690.00,
                'owner_id' => 1,
                'category_id' => 3,
            ],

            // Chapéus de Sol e Pergolas
            [
                'Name' => 'Chapéu de Sol Redondo 2.5m',
                'Description' => 'Chapéu redondo com haste central e tecido beje com proteção UV.',
                'Material' => 'Alumínio e Poliéster UV',
                'img' => '/img/20.jpg',
                'Cost' => 139.00,
                'owner_id' => 1,
                'category_id' => 4,
            ],
            [
                'Name' => 'Pergola Alumínio 3x3',
                'Description' => 'Pérgola autónoma com lâminas ajustáveis e estrutura em alumínio lacado.',
                'Material' => 'Alumínio Lacado',
                'img' => '/img/18.jpg',
                'Cost' => 620.00,
                'owner_id' => 1,
                'category_id' => 4,
            ],
            [
                'Name' => 'Chapéu de Sol Quadrado 3x3',
                'Description' => 'Cobertura quadrada generosa em lona resistente com mastro reforçado.',
                'Material' => 'Aço e Poliéster UV',
                'img' => '/img/19.jpg',
                'Cost' => 229.00,
                'owner_id' => 1,
                'category_id' => 4,
            ],
            [
                'Name' => 'Pergola Madeira com Cobertura',
                'Description' => 'Estrutura em madeira tratada com cobertura em lona natural impermeável.',
                'Material' => 'Madeira de Teca e Lona',
                'img' => '/img/17.jpg',
                'Cost' => 780.00,
                'owner_id' => 1,
                'category_id' => 4,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(
                ['Name' => $product['Name']],
                $product
            );
        }
    }
}
