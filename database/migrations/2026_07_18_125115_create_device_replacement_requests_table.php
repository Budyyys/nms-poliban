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
        Schema::create('device_replacement_requests', function (Blueprint $table) {

    $table->id();

    $table->foreignId('ticket_id')
        ->constrained('tickets')
        ->cascadeOnDelete();

    $table->foreignId('device_id')
        ->constrained('devices')
        ->cascadeOnDelete();

    $table->foreignId('requested_by')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->foreignId('approved_by')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->text('reason');

    $table->enum('status', [
    'pending',
    'approved',
    'rejected',
    'completed'
])->default('pending');

    $table->text('approval_notes')->nullable();

    $table->timestamp('approved_at')
        ->nullable();

    $table->timestamp('completed_at')
        ->nullable();

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_replacement_requests');
    }
};
