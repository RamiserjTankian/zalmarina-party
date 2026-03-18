<?php

namespace Database\Seeders;

use App\Models\AybProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AybProductSeeder extends Seeder
{
    public function run(): void
    {
        $currency = config('pos.currency', 'MXN');

        $products = [
            [
                'name' => 'Paloma Marina',
                'type' => 'beverage',
                'price' => 250.00,
                'sort_order' => 10,
                'notes' => 'Tequila, toronja, sal de mar y soda.',
            ],
            [
                'name' => 'Margarita Costa',
                'type' => 'beverage',
                'price' => 260.00,
                'sort_order' => 20,
                'notes' => 'Tequila blanco, licor de naranja y limón.',
            ],
            [
                'name' => 'Mezcal Mule',
                'type' => 'beverage',
                'price' => 270.00,
                'sort_order' => 30,
                'notes' => 'Mezcal, ginger beer y limón.',
            ],
            [
                'name' => 'Mojito Tropical',
                'type' => 'beverage',
                'price' => 240.00,
                'sort_order' => 40,
                'notes' => 'Ron, hierbabuena, limón y fruta tropical.',
            ],
            [
                'name' => 'Gin Tonic Zal',
                'type' => 'beverage',
                'price' => 250.00,
                'sort_order' => 50,
                'notes' => 'Gin premium, tónica y botánicos cítricos.',
            ],
            [
                'name' => 'Carajillo de la Casa',
                'type' => 'beverage',
                'price' => 230.00,
                'sort_order' => 60,
                'notes' => 'Licor de café y espresso frío.',
            ],
            [
                'name' => 'Negroni del Puerto',
                'type' => 'beverage',
                'price' => 280.00,
                'sort_order' => 70,
                'notes' => 'Gin, vermut rosso y bitter italiano.',
            ],
            [
                'name' => 'Spritz de Maracuyá',
                'type' => 'beverage',
                'price' => 240.00,
                'sort_order' => 80,
                'notes' => 'Espumoso, maracuyá y agua mineral.',
            ],
            [
                'name' => 'Agua Mineral',
                'type' => 'beverage',
                'price' => 70.00,
                'sort_order' => 90,
                'notes' => 'Botella individual.',
            ],
            [
                'name' => 'Refresco',
                'type' => 'beverage',
                'price' => 60.00,
                'sort_order' => 100,
                'notes' => 'Lata individual.',
            ],
            [
                'name' => 'Taco de Camarón',
                'type' => 'food',
                'price' => 130.00,
                'sort_order' => 200,
                'notes' => 'Taco estilo costa con camarón y aderezo cítrico.',
            ],
            [
                'name' => 'Taco de Pulpo',
                'type' => 'food',
                'price' => 145.00,
                'sort_order' => 210,
                'notes' => 'Pulpo al grill con cebolla morada y salsa tatemada.',
            ],
            [
                'name' => 'Tostada de Atún',
                'type' => 'food',
                'price' => 180.00,
                'sort_order' => 220,
                'notes' => 'Atún fresco, aguacate y ponzu.',
            ],
            [
                'name' => 'Aguachile Verde',
                'type' => 'food',
                'price' => 260.00,
                'sort_order' => 230,
                'notes' => 'Camarón curtido con chile verde, pepino y cebolla.',
            ],
            [
                'name' => 'Ceviche de Pesca del Día',
                'type' => 'food',
                'price' => 240.00,
                'sort_order' => 240,
                'notes' => 'Pesca fresca marinada con cítricos y hierbas.',
            ],
            [
                'name' => 'Papas Trufadas',
                'type' => 'food',
                'price' => 160.00,
                'sort_order' => 250,
                'notes' => 'Papas fritas con aceite de trufa y parmesano.',
            ],
            [
                'name' => 'Guacamole con Totopos',
                'type' => 'food',
                'price' => 150.00,
                'sort_order' => 260,
                'notes' => 'Guacamole fresco preparado al momento.',
            ],
            [
                'name' => 'Hamburguesa Zal',
                'type' => 'food',
                'price' => 280.00,
                'sort_order' => 270,
                'notes' => 'Carne de res, queso, cebolla caramelizada y papas.',
            ],
        ];

        foreach ($products as $product) {
            $slug = Str::slug($product['name']);

            AybProduct::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $product['name'],
                    'slug' => $slug,
                    'type' => $product['type'],
                    'currency' => $currency,
                    'price' => $product['price'],
                    'is_active' => true,
                    'sort_order' => $product['sort_order'],
                    'notes' => $product['notes'],
                ]
            );
        }

        $this->command?->info('✅ Productos AyB creados/actualizados: ' . count($products));
    }
}
