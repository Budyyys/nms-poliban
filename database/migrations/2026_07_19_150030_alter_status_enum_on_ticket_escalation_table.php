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
            ALTER TABLE ticket_escalations
            MODIFY status ENUM(
                'sent',
                'reviewed',
                'escalated'
            ) NOT NULL DEFAULT 'sent'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE ticket_escalations
            MODIFY status ENUM(
                'sent',
                'reviewed'
            ) NOT NULL DEFAULT 'sent'
        ");
    }
};