<?php

namespace Database\Seeders;

use App\Models\RsvpContact;
use Illuminate\Database\Seeder;

class RsvpContactSeeder extends Seeder
{
    public function run(): void
    {
        RsvpContact::updateOrCreate(['name' => 'Nkoli Onunkwo'], ['phone' => null, 'sort_order' => 1]);
        RsvpContact::updateOrCreate(['name' => 'Dr. Ifeanyi Uzoigwe'], ['phone' => null, 'sort_order' => 2]);
    }
}