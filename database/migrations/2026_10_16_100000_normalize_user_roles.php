<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Unifica los roles en tres valores: superadmin, owner y cashier.
 *
 * Antes convivían: admin, cashier, cajero y client.
 *  - admin  -> el administrador más antiguo pasa a superadmin; el resto a owner.
 *  - client -> owner.
 *  - cajero / cashier -> cashier.
 *
 * ATENCIÓN: el registro público anterior creaba a los clientes con el valor
 * por defecto 'cajero'. Si ya tienes clientes reales registrados, revisa que
 * queden como 'owner' tras migrar.
 */
return new class extends Migration
{
    public function up(): void
    {
        $firstAdminId = DB::table('users')->where('role', 'admin')->orderBy('id')->value('id');

        if ($firstAdminId) {
            DB::table('users')->where('id', $firstAdminId)->update(['role' => 'superadmin']);
        }

        DB::table('users')->where('role', 'admin')->update(['role' => 'owner']);
        DB::table('users')->where('role', 'client')->update(['role' => 'owner']);
        DB::table('users')->whereIn('role', ['cajero', 'cashier'])->update(['role' => 'cashier']);

        // Mínimo privilegio por defecto: un usuario sin rol explícito es cajero.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('cashier')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('cajero')->change();
        });

        DB::table('users')->where('role', 'superadmin')->update(['role' => 'admin']);
        DB::table('users')->where('role', 'owner')->update(['role' => 'admin']);
    }
};
