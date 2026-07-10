<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'groom_full_name' => 'Manna Obiajulu Ndubisi Onunkwo',
                'bride_full_name' => 'Tochi Odinaka Uzoigwe',
                'hashtag' => '#TochiAndManna2026',
                'couple_email' => 'mannaonunkwo@gmail.com',
                'love_story' => null, // to be filled in once the couple sends their write-up

                'bride_family_line' => 'Arc Ifeanyi & Dr (Mrs) Gloria Uzoigwe',
                'groom_family_line' => 'Late (Mr) Kenneth and Mrs Lucky Onunkwo',

                'wedding_date' => '2026-12-22',
                'wedding_time' => '11:00',
                'wedding_venue' => 'Cathedral Church of Good Shepherd, Enugu',
                'reception_venue' => 'Cathedral Church of Good Shepherd',
                'wedding_address_full' => null,

                'color_theme_label' => 'Gold, Purple, Cream',

                'heading_font' => 'Fraunces',
                'body_font' => 'Onest',
                'palette' => [
                    'primary' => '#C9A84C',   // gold
                    'secondary' => '#E8D5A3', // gold-light
                    'accent' => '#FAF7F2',    // ivory
                    'text' => '#0D0D0D',      // obsidian/black
                ],

                'rsvp_deadline' => null, // set once the couple confirms a cutoff
                'max_guests_per_rsvp' => 10,

                'gallery_locked' => false,
                'gallery_password' => null,

                'memories_mode' => 'auto_on_wedding_day',

                'checkin_password' => 'TM-CHECKIN-2026', // change before going live

                'gift_bank_transfer_enabled' => true,
                'gift_paystack_enabled' => false,
                'gift_flutterwave_enabled' => false,
                'gift_links_enabled' => false,
            ]
        );
    }
}