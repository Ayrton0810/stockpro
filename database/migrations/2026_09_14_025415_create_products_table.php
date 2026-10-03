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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('restrict');
        $table->string('sku')->unique();
        $table->string('name');
        $table->text('description')->nullable();
        $table->string('unit_type')->default('unit');
        
        $table->decimal('cost_price', 12, 2)->default(0.00);
        $table->decimal('sale_price', 12, 2)->default(0.00);
        
        $table->integer('current_stock')->default(0);
        $table->integer('min_stock')->default(5);
        
        $table->string('image')->nullable();
        
        // Atributos dinámicos por rubro (talla, color, vencimiento, etc.)
        $table->json('attributes')->nullable();
        
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        
        $table->index(['sku', 'name']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
