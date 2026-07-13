<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gift_links', function (Blueprint $table) {
            $table->string('currency_tag', 50)->nullable()->after('url');
            $table->text('description')->nullable()->after('currency_tag');
        });
    }

    public function down(): void
    {
        Schema::table('gift_links', function (Blueprint $table) {
            $table->dropColumn(['currency_tag', 'description']);
        });
    }
};
