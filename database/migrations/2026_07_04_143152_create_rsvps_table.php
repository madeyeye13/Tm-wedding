<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();

            // Step 1: who they are
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('relationship'); // App\Enums\GuestRelationship value

            // Step 2: attendance
            $table->boolean('attending');
            $table->unsignedTinyInteger('additional_guests')->default(0); // capped at (max_guests_per_rsvp - 1) in FormRequest, not DB
            $table->json('additional_guest_names')->nullable(); // ["Jane Doe", "John Doe"]

            // Step 3: message / review
            $table->text('message')->nullable();

            // System fields
            $table->string('edit_token', 64)->unique(); // magic-link token so guest can revisit & edit their own RSVP
            $table->string('qr_token', 64)->unique()->nullable(); // generated only when attending = true
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};