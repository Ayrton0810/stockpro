<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Función rápida para crear o buscar categorías con slug
        $createCategory = function ($name, $description) {
            return Category::firstOrCreate(
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'description' => $description
                ]
            );
        };

        // 1. Crear algunas categorías de prueba
        $electronica = $createCategory('Electrónica', 'Dispositivos y gadgets');
        $calzado     = $createCategory('Calzado', 'Zapatos y zapatillas');
        $alimentos   = $createCategory('Alimentos y Bebidas', 'Consumibles');
        $hogar       = $createCategory('Hogar', 'Artículos para el hogar');

        // 2. Lista de productos de prueba
        $products = [
            [
                'category_id'   => $electronica->id,
                'sku'           => 'LAP-DELL-15',
                'name'          => 'Laptop Dell Inspiron 15',
                'description'   => 'Laptop para trabajo y estudio con procesador Intel i5.',
                'unit_type'     => 'unit',
                'cost_price'    => 450.00,
                'sale_price'    => 600.00,
                'current_stock' => 15,
                'min_stock'     => 3,
                'is_active'     => true,
                'attributes'    => ['RAM' => '16GB', 'Almacenamiento' => '512GB SSD', 'Color' => 'Gris'],
            ],
            [
                'category_id'   => $electronica->id,
                'sku'           => 'AUD-SNO-WH1000',
                'name'          => 'Audífonos Bluetooth Sony WH-1000XM4',
                'description'   => 'Audífonos inalámbricos con cancelación de ruido activa.',
                'unit_type'     => 'unit',
                'cost_price'    => 180.00,
                'sale_price'    => 250.00,
                'current_stock' => 8,
                'min_stock'     => 2,
                'is_active'     => true,
                'attributes'    => ['Color' => 'Negro', 'Autonomía' => '30h', 'Conectividad' => 'Bluetooth 5.0'],
            ],
            [
                'category_id'   => $calzado->id,
                'sku'           => 'ZAP-NIKE-RUN-42',
                'name'          => 'Zapatillas Nike Revolution 6',
                'description'   => 'Calzado deportivo para running de alto rendimiento.',
                'unit_type'     => 'unit',
                'cost_price'    => 40.00,
                'sale_price'    => 75.00,
                'current_stock' => 25,
                'min_stock'     => 5,
                'is_active'     => true,
                'attributes'    => ['Talla' => '42', 'Color' => 'Azul / Blanco', 'Material' => 'Malla respirable'],
            ],
            [
                'category_id'   => $calzado->id,
                'sku'           => 'ZAP-ADID-CAS-39',
                'name'          => 'Zapatillas Adidas Grand Court',
                'description'   => 'Zapatillas urbanas de estilo clásico.',
                'unit_type'     => 'unit',
                'cost_price'    => 35.00,
                'sale_price'    => 65.00,
                'current_stock' => 4,
                'min_stock'     => 5,
                'is_active'     => true,
                'attributes'    => ['Talla' => '39', 'Color' => 'Blanco / Negro'],
            ],
            [
                'category_id'   => $alimentos->id,
                'sku'           => 'CAF-COL-500G',
                'name'          => 'Café Molido Gourmet 500g',
                'description'   => 'Café 100% arábica de origen colombiano.',
                'unit_type'     => 'unit',
                'cost_price'    => 4.50,
                'sale_price'    => 8.00,
                'current_stock' => 50,
                'min_stock'     => 10,
                'is_active'     => true,
                'attributes'    => ['Tueste' => 'Medio', 'Origen' => 'Colombia', 'Peso' => '500g'],
            ],
            [
                'category_id'   => $hogar->id,
                'sku'           => 'CAF-EXPR-OSTER',
                'name'          => 'Cafetera Express Oster Prima Latte',
                'description'   => 'Cafetera para espresso, cappuccino y latte.',
                'unit_type'     => 'unit',
                'cost_price'    => 90.00,
                'sale_price'    => 140.00,
                'current_stock' => 6,
                'min_stock'     => 2,
                'is_active'     => true,
                'attributes'    => ['Presión' => '15 Bares', 'Capacidad' => '1.5L', 'Color' => 'Acero Inoxidable'],
            ],
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(['sku' => $prod['sku']], $prod);
        }
    }
}