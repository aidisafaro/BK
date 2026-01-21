<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        TicketType::insert([
            ['name' => 'Tiket Standar', 'type' => 'Reguler'],
            ['name' => 'Tiket Premium', 'type' => 'VIP'],
            ['name' => 'Tiket Promo Awal', 'type' => 'Early Bird'],
        ]);
    }
}
