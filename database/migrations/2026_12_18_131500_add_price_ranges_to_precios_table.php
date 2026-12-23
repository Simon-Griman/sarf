<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('precios', function (Blueprint $table) {
            $table->dropUnique('precios_barriles_unique');
            $table->renameColumn('barriles', 'valor_minimo');
            $table->integer('valor_maximo')->nullable();
        });

        DB::table('precios')->update([
            'valor_maximo' => DB::raw('valor_minimo'),
        ]);

        Schema::table('precios', function (Blueprint $table) {
            $table->integer('valor_maximo')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('precios', function (Blueprint $table) {
            $table->integer('barriles')->nullable();
        });

        DB::table('precios')->update([
            'barriles' => DB::raw('valor_minimo'),
        ]);

        Schema::table('precios', function (Blueprint $table) {
            $table->integer('barriles')->nullable(false)->change();
        });

        Schema::table('precios', function (Blueprint $table) {
            $table->unique('barriles');
            $table->dropColumn(['valor_minimo', 'valor_maximo']);
        });
    }
};
