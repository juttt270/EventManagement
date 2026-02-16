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
        Schema::create('registers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Full name of the user');
            $table->string('email')->unique()->index()->comment('Unique email address');
            $table->string('department')->comment('Department name');
            $table->string('enrollment_id')->unique()->index()->comment('Unique enrollment ID');
            $table->string('password')->comment('Hashed password');
            $table->timestamps();
            // Note: role column is added in a separate migration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registers');
    }
};