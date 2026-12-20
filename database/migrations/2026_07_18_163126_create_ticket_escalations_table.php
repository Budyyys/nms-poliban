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

        Schema::create('ticket_escalations', function (Blueprint $table) {

    $table->id();

    $table->foreignId('ticket_id')
        ->unique()
        ->constrained('tickets')
        ->cascadeOnDelete();

    $table->foreignId('reported_by')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->text('reason');

    $table->integer('overdue_days');

    $table->enum('status',[
        'sent',
        'reviewed'
    ])->default('sent');

    $table->timestamp('reported_at')
        ->useCurrent();

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_escalations');
    }
};
