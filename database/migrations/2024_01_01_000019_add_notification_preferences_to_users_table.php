<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_in_app')->default(true)->after('last_activity_at');
            $table->boolean('notify_email')->default(true)->after('notify_in_app');
            $table->boolean('notify_whatsapp')->default(true)->after('notify_email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notify_in_app', 'notify_email', 'notify_whatsapp']);
        });
    }
};
