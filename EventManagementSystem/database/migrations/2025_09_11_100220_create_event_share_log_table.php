<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('event_share_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('registers')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->string('platform', 50);
            $table->text('share_message')->nullable();
            $table->timestamp('shared_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_share_log');
    }
};