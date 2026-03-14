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
    Schema::create('moods', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // User se connect karne ke liye
        $table->string('mood_value'); // 'Happy', 'Sad' ya numeric value save karne ke liye
        $table->timestamps(); // created_at aur updated_at ke liye
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moods');
    }
};
