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
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM(
                'superadmin',
                'head-upa',
                'head-network',
                'admin',
                'technician',
                'user'
            ) NOT NULL DEFAULT 'user'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM(
                'superadmin',
                'admin',
                'technician',
                'user'
            ) NOT NULL DEFAULT 'user'
        ");
    }
};