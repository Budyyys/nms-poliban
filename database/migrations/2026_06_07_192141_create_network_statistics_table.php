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
        Schema::create('network_statistics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('download_bps');

            $table->unsignedBigInteger('upload_bps');

            $table->decimal('latency', 8, 2);

            $table->decimal('packet_loss', 5, 2);

            $table->unsignedInteger('active_users')
                ->default(0);

            $table->timestamps();

            $table->index([
                'device_id',
                'created_at'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_statistics');
    }
};