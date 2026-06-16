<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('category', 32)->nullable()->after('remarks');
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->unsignedTinyInteger('score')->default(0)->after('remarks');
        });

        Schema::table('summaries', function (Blueprint $table) {
            $table->json('results')->nullable()->after('summary');
        });
    }

    public function down(): void
    {
        Schema::table('summaries', function (Blueprint $table) {
            $table->dropColumn('results');
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn('score');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
