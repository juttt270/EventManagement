<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('media_gallery', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->unsignedBigInteger('event_id')->nullable();
            $table->string('file_type');
            $table->string('file_url');
            $table->foreignId('uploaded_by')->constrained('registers')->onDelete('cascade');
            $table->string('caption', 150)->nullable();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('media_gallery');
    }
};