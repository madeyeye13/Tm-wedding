<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gift_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('label')->nullable(); // e.g. "Naira Account", "USD (Domiciliary)"
            $table->string('account_name');
            $table->string('account_number');
            $table->string('bank_name');
            $table->string('currency', 10)->default('NGN'); // NGN, USD, GBP, EUR...
            $table->boolean('enabled')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gift_accounts');
    }
};