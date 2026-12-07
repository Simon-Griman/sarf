<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foros', function (Blueprint $table) {
            $table->string('estado', 20)->default('pendiente')->after('descripcion');
        });
    }

    public function down(): void
    {
        Schema::table('foros', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
    }
};
