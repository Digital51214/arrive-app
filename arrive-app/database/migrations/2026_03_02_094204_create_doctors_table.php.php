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
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // e.g. Jennifer Miller
        $table->string('type'); // Therapist, Psychologist, Coach
        $table->string('hospital'); // Mercy Hospital
        $table->string('category'); // Anxiety, Trauma, Mental, CBT
        $table->decimal('rating', 2, 1)->default(4.8); //
        $table->string('availability'); // 10:30am - 5:30pm
        $table->string('image_url')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
