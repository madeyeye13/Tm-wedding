<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name')->nullable();
            $table->string('type'); // image | video
            $table->string('path'); // optimized/compressed file
            $table->string('thumbnail_path')->nullable(); // poster frame for video, thumb for image
            $table->string('caption')->nullable();
            $table->boolean('approved')->default(true); // flip to false if you want moderation later
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memories');
    }
};