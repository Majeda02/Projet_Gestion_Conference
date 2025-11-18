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
        Schema::create('visiteurs', function (Blueprint $table) {
            $table->id();
            $table->string('firstName')->unique();
            $table->string('lastName')->unique();
            $table->String('age');
            $table->enum('Gender', ['male', 'female']);
            $table->string('number')->unique();
            $table->string('email')->unique();
            $table->string('thematic');
            $table->string('axe');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visiteurs');
    }
};
