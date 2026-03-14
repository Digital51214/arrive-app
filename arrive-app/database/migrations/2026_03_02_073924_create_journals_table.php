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
    Schema::create('journals', function (Blueprint $table) {
        $table->id();
        $table->integer('user_id');
        $table->decimal('mood_rate', 3, 1)->nullable(); 
        $table->string('color_code')->nullable();
        $table->string('mood')->nullable();
        $table->string('title')->nullable(); 
        $table->text('tags')->nullable(); // Column yahan ek hi baar aayega
        $table->text('content')->nullable(); 
        $table->text('difficulties')->nullable(); 
        $table->text('images')->nullable(); 
        $table->string('category')->default('journal');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
