<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->string('numero_factura', 20)->nullable();
            $table->string('pdf_path')->nullable();
        });

        DB::table('facturas')->orderBy('id')->get(['id'])->each(function (object $factura) {
            DB::table('facturas')
                ->where('id', $factura->id)
                ->update(['numero_factura' => sprintf('FAC-%06d', $factura->id)]);
        });

        Schema::table('facturas', function (Blueprint $table) {
            $table->unique('numero_factura');
        });
    }

    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->dropUnique(['numero_factura']);
            $table->dropColumn(['numero_factura', 'pdf_path']);
        });
    }
};
