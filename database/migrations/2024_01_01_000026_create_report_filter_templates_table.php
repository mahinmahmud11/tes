<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_filter_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->json('filters')->nullable(); // date_from, date_to, status, technician_id, category_id, priority
            $table->json('columns')->nullable();  // array of column keys to include
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_filter_templates');
    }
};
