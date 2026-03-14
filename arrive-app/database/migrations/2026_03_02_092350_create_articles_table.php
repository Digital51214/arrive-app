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
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // e.g. How Mindfulness Can Support You
        $table->string('category'); // Mindfulness, Motivation, Self-Care
        $table->string('author')->nullable(); // Anna Love, dr.George
        $table->text('content'); // Full article text
        $table->string('reading_time')->default('2 min read'); //
        $table->string('image_url')->nullable(); 
        $table->date('published_date')->nullable(); // Jul 13, 2024
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
