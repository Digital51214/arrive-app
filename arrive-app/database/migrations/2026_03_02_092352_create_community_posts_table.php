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
    Schema::create('community_posts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // Post karne wala user
        $table->text('content'); // e.g. Take one step at a time...
        $table->integer('likes_count')->default(0); //
        $table->unsignedBigInteger('parent_id')->nullable(); // Agar reply hai to main post ki ID
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_posts');
    }
};
