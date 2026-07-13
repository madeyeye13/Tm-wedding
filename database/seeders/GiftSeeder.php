<?php

namespace Database\Seeders;

use App\Models\GiftLink;
use Illuminate\Database\Seeder;

class GiftSeeder extends Seeder
{
    public function run(): void
    {
        // Add Revolut link (multiple currencies)
        GiftLink::create([
            'label' => 'Revolut',
            'url' => 'https://revolut.me/manna_o',
            'currency_tag' => 'USD, GBP, EUR, CAD, AUD',
            'description' => 'Hey! Follow this link to send me money on Revolut',
            'enabled' => true,
            'sort_order' => 1,
        ]);

        // Add Interac link (Canada only)
        GiftLink::create([
            'label' => 'Interac e-Transfer',
            'url' => 'mailto:Mannaonunkwo@gmail.com?subject=Interac%20e-Transfer&body=I%20want%20to%20send%20you%20a%20gift%20via%20Interac%20e-Transfer',
            'currency_tag' => 'CAD',
            'description' => 'Send directly to: Mannaonunkwo@gmail.com',
            'enabled' => true,
            'sort_order' => 2,
        ]);

        // Additional gift accounts can be added via the admin panel
        // Go to /admin/gift-accounts to add:
        // - NGN Bank Account (local transfer)
        // - USD Bank Account (if provided)
    }
}