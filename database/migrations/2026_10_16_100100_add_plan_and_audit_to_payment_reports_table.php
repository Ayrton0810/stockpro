<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_reports', function (Blueprint $table) {
            // Plan que el cliente dice estar pagando (antes se deducía del monto).
            $table->string('plan')->default('pro')->after('user_id');

            // Auditoría: quién aprobó o rechazó el pago y cuándo.
            $table->foreignId('processed_by')->nullable()->after('status')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable()->after('processed_by');

            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::table('payment_reports', function (Blueprint $table) {
            $table->dropIndex(['reference']);
            $table->dropConstrainedForeignId('processed_by');
            $table->dropColumn(['plan', 'processed_at']);
        });
    }
};
