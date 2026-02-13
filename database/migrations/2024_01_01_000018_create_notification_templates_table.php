<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->comment('e.g. email_new_ticket, whatsapp_chat_message');
            $table->string('channel', 20)->comment('email, whatsapp');
            $table->string('subject')->nullable()->comment('Email only');
            $table->text('body');
            $table->text('variables_help')->nullable()->comment('Placeholder help text');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
