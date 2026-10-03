<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Usuario que registró el movimiento
            $table->enum('type', ['in', 'out', 'adjustment']); // Tipo: Entrada, Salida, Ajuste
            $table->integer('quantity'); // Cantidad cambiada
            $table->integer('previous_stock'); // Stock antes del movimiento
            $table->integer('new_stock'); // Stock resultante
            $table->string('reference')->nullable(); // Nro de factura, orden de compra, ticket, etc.
            $table->text('notes')->nullable(); // Razón o descripción del movimiento
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};