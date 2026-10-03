<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Ejecutar seeders base
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            CategorySupplierSeeder::class,
        ]);

        // 2. Generar 20 productos ficticios usando el Factory
        $products = Product::factory(20)->create();

        // 3. Vincular cada producto con un proveedor al azar (y asignar last_cost_price)
        $suppliers = Supplier::all();
        
        if ($suppliers->isNotEmpty()) {
            foreach ($products as $product) {
                $product->suppliers()->attach($suppliers->random()->id, [
                    'last_cost_price' => $product->cost_price
                ]);
            }
        }
    }
}