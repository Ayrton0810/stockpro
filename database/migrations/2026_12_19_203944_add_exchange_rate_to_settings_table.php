<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('exchange_rate', 14, 4)->default(0)->after('tax_percentage');
            $table->timestamp('exchange_rate_updated_at')->nullable()->after('exchange_rate');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['exchange_rate', 'exchange_rate_updated_at']);
        });
    }
};
