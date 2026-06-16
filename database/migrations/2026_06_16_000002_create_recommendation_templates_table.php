<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_templates', function (Blueprint $table) {
            $table->id();
            $table->string('category', 32);
            $table->string('severity', 64);
            $table->longText('recommendation');
            $table->timestamps();

            $table->index(['category', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_templates');
    }
};
