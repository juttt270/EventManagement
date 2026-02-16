<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('event_waitlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('eventregistrations')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('registers')->onDelete('cascade');
            $table->string('status')->default('waiting');
            $table->timestamp('waitlist_time')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_waitlist');
    }
};