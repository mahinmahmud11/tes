<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_reminder_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
            $table->string('type', 20)->comment('response, resolution');
            $table->timestamp('sent_at');
            $table->timestamps();

            $table->unique(['ticket_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_reminder_log');
    }
};
