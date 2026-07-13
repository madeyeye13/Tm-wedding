<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            $table->unsignedInteger('heart_count')->default(0);
            $table->unsignedInteger('congrats_count')->default(0);
            $table->json('reactions')->nullable(); // Store user reactions
        });
    }

    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            $table->dropColumn(['heart_count', 'congrats_count', 'reactions']);
        });
    }
};