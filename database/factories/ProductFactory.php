<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $productosReales = [
            'Harina de Maíz PAN 1kg',
            'Refresco Coca-Cola 2L',
            'Arroz Blanco Grano Largo 1kg',
            'Leche Completa 1L',
            'Aceite Vegetal 1L',
            'Pasta Spaghetti 500g',
            'Jabón en Polvo MultiUso 1kg',
            'Detergente Líquido Para Ropa 2L',
            'Galletas Saladas Crackers',
            'Avena en Hojuelas 400g',
            'Atún en Lomo en Aceite 140g',
            'Salsa de Tomate Ketchup 397g',
            'Café Molido Gourmet 250g',
            'Mantequilla con Sal 200g',
            'Queso Blanco Duro 1kg',
            'Pan Molde Integral 500g',
            'Agua Mineral Sin Gas 1.5L',
            'Servilletas Dobladas 100ud',
            'Papel Higiénico 4 Rollos',
            'Chocolate en Barra 100g'
        ];

        $costo = fake()->randomFloat(2, 0.80, 15.00);

        return [
            'category_id'   => Category::inRandomOrder()->first()?->id ?? 1,
            'sku'           => 'SKU-' . fake()->unique()->numberBetween(1000, 9999),
            'name'          => fake()->unique()->randomElement($productosReales),
            'description'   => 'Producto de consumo masivo para inventario general.',
            'unit_type'     => 'unidad',
            'cost_price'    => $costo,
            'sale_price'    => round($costo * 1.30, 2), // Margen del 30%
            'current_stock' => fake()->numberBetween(15, 80),
            'min_stock'     => 5,
            'is_active'     => true,
        ];
    }
}