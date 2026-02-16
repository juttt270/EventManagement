<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description');
            $table->string('category');
            $table->date('date');
            $table->time('time');
            $table->string('venue', 100);
            $table->foreignId('organizer_id')->constrained('registers')->onDelete('cascade');
            $table->string('banner_image')->nullable();
            $table->integer('max_participants')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
};