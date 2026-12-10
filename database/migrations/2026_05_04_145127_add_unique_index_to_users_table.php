<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropUnique(['cedula']);
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('CREATE UNIQUE INDEX users_email_active_unique ON users (email) WHERE deleted_at IS NULL');
            DB::statement('CREATE UNIQUE INDEX users_cedula_active_unique ON users (cedula) WHERE deleted_at IS NULL');

            return;
        }

        if (DB::getDriverName() === 'mysql') {
            $sql = 'ALTER TABLE users ADD UNIQUE INDEX users_email_active_unique ((IF(deleted_at IS NULL, email, NULL)))';
            $sql2 = 'ALTER TABLE users ADD UNIQUE INDEX users_cedula_active_unique ((IF(deleted_at IS NULL, cedula, NULL)))';

            DB::statement($sql);
            DB::statement($sql2);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS users_email_active_unique');
            DB::statement('DROP INDEX IF EXISTS users_cedula_active_unique');

            Schema::table('users', function (Blueprint $table) {
                $table->unique('email');
                $table->unique('cedula');
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_email_active_unique');
            $table->dropIndex('users_cedula_active_unique');
            $table->unique('email');
            $table->unique('cedula');
        });
    }
};
