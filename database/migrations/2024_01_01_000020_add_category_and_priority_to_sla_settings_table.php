<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sla_settings', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('name')->constrained('categories')->onDelete('cascade');
            $table->string('priority', 20)->nullable()->after('category_id')->comment('low, medium, high, urgent');
        });
    }

    public function down(): void
    {
        Schema::table('sla_settings', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'priority']);
        });
    }
};
