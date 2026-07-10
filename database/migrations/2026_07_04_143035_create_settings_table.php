<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Couple info
            $table->string('groom_full_name');
            $table->string('bride_full_name');
            $table->string('hashtag')->nullable();
            $table->string('couple_email');
            $table->text('love_story')->nullable();

            // Family info
            $table->string('bride_family_line')->nullable(); // e.g. "Arc Ifeanyi & Dr (Mrs) Gloria Uzoigwe"
            $table->string('groom_family_line')->nullable(); // e.g. "Late (Mr) Kenneth and Mrs Lucky Onunkwo"

            // Wedding event details — NEVER exposed on public pages, only pulled into
            // confirmation emails for guests who RSVP'd "attending".
            $table->date('wedding_date');
            $table->time('wedding_time');
            $table->string('wedding_venue');
            $table->string('reception_venue')->nullable();
            $table->string('wedding_address_full')->nullable(); // full address for maps link in email only

            // Wedding color theme (free description, informational)
            $table->string('color_theme_label')->nullable(); // e.g. "Gold, Purple, Cream"

            // Theme engine
            $table->string('heading_font')->default('Fraunces');
            $table->string('body_font')->default('Onest');
            $table->json('palette')->nullable(); // {"primary":"#6B21A8","secondary":"#B08D57","accent":"#FAF7F0", ...}

            // Logo / hero
            $table->string('logo_path')->nullable();
            $table->foreignId('hero_gallery_image_id')->nullable();

            // RSVP controls
            $table->dateTime('rsvp_deadline')->nullable();
            $table->unsignedTinyInteger('max_guests_per_rsvp')->default(10); // self + additional, capped

            // Gallery controls
            $table->boolean('gallery_locked')->default(false);
            $table->string('gallery_password')->nullable();

            // Memories controls
            $table->string('memories_mode')->default('auto_on_wedding_day'); // off | on | auto_on_wedding_day

            // Check-in controls
            $table->string('checkin_password')->nullable(); // required only when a GUEST scans; staff scanner bypasses this

            // Gift method toggles
            $table->boolean('gift_bank_transfer_enabled')->default(true);
            $table->boolean('gift_paystack_enabled')->default(false);
            $table->boolean('gift_flutterwave_enabled')->default(false);
            $table->boolean('gift_links_enabled')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};