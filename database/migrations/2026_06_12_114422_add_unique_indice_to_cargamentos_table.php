<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('CREATE UNIQUE INDEX cargamentos_nro_embarque_active_unique ON cargamentos (nro_embarque) WHERE deleted_at IS NULL');

            return;
        }

        DB::statement('ALTER TABLE cargamentos ADD UNIQUE INDEX cargamentos_nro_embarque_active_unique ((IF(deleted_at IS NULL, nro_embarque, NULL)))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS cargamentos_nro_embarque_active_unique');

            return;
        }

        DB::statement('ALTER TABLE cargamentos DROP INDEX cargamentos_nro_embarque_active_unique');
    }
};
