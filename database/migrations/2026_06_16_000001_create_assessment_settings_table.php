<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('category', 32);
            $table->string('severity', 64);
            $table->unsignedInteger('min_score');
            $table->unsignedInteger('max_score')->nullable();
            $table->timestamps();

            $table->unique(['category', 'severity']);
            $table->index(['category', 'min_score', 'max_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_settings');
    }
};
