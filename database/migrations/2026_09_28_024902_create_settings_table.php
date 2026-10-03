<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('StockPro System');
            $table->string('tax_id')->nullable(); // RIF / NIT / Cédula Fiscal
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('currency_symbol', 10)->default('$');
            $table->decimal('tax_percentage', 5, 2)->default(16.00); // IVA u otro impuesto por defecto
            $table->text('receipt_footer')->nullable(); // Mensaje al final del ticket
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};