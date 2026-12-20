<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('device_replacements', function (Blueprint $table) {

            $table->id();

            $table->foreignId('replacement_request_id')
                ->constrained('device_replacement_requests')
                ->cascadeOnDelete();

            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();

            $table->string('old_hostname')->nullable();
            $table->string('new_hostname')->nullable();

            $table->ipAddress('old_ip_address');
            $table->ipAddress('new_ip_address');

            $table->string('old_mac_address');
            $table->string('new_mac_address');

            $table->string('old_interface')->nullable();
            $table->string('new_interface')->nullable();

            $table->foreignId('replaced_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('replaced_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_replacements');
    }
};