<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('registers')->onDelete('cascade');
            $table->boolean('attended')->default(false);
            $table->timestamp('marked_at')->nullable();
            $table->timestamps();
            
            $table->unique(['event_id', 'student_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendance');
    }
};