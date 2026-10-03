<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'company_name'    => 'StockPro System',
                'tax_id'          => 'J-12345678-0',
                'phone'           => '+58 412-1234567',
                'email'           => 'contacto@stockpro.com',
                'address'         => 'Av. Principal #123, Centro',
                'currency_symbol' => '$',
                'tax_percentage'  => 16.00,
                'receipt_footer'  => '¡Gracias por su compra! Conserve este ticket.',
            ]
        );
    }
}