<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('facturas', 'facturas_cargamento_id_index')) {
            Schema::table('facturas', function (Blueprint $table) {
                $table->index('cargamento_id');
            });
        }

        Schema::table('facturas', function (Blueprint $table) {
            $table->dropUnique('facturas_cargamento_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->unique('cargamento_id');
            $table->dropIndex('facturas_cargamento_id_index');
        });
    }
};
