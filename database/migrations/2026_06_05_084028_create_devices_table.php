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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('building_id')
                ->constrained('buildings')
                ->cascadeOnDelete();

            $table->foreignId('device_type_id')
                ->constrained('device_types')
                ->cascadeOnDelete();

            $table->string('nama_device');

            $table->string('hostname')->nullable();

            $table->string('ip_address', 45);

            $table->string('mac_address')->unique();

            $table->string('interface')->nullable();

            $table->enum('status', [
                'up',
                'down',
                'busy'
            ])->default('down');

            $table->timestamp('last_seen_at')->nullable();

            $table->string('mikrotik_netwatch_id')->nullable();

            $table->string('mikrotik_lease_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};