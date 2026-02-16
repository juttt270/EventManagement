<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('calendar_sync', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('registers')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->enum('calendar_type', ['google', 'outlook', 'apple', 'other']);
            $table->string('sync_token')->nullable();
            $table->timestamp('sync_at')->useCurrent();
            $table->timestamps();
            
            $table->unique(['user_id', 'event_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('calendar_sync');
    }
};