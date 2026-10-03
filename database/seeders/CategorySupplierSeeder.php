<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySupplierSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías básicas con slug
        $categories = ['Bebidas', 'Alimentos Secos', 'Lácteos', 'Limpieza', 'Snacks'];
        
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat],
                ['slug' => Str::slug($cat)]
            );
        }

        // Proveedores básicos con tax_id requerido
        Supplier::create([
            'company_name' => 'Distribuidora Central C.A.',
            'tax_id'       => 'J-12345678-0',
            'email'        => 'ventas@distcentral.com',
            'phone'        => '0414-1112233',
        ]);

        Supplier::create([
            'company_name' => 'Comercializadora del Sur',
            'tax_id'       => 'J-87654321-9',
            'email'        => 'contacto@delsur.com',
            'phone'        => '0424-4445566',
        ]);
    }
}