<?php

namespace Database\Seeders;

use App\Models\TipeTicket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipeTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipeTickets = [
            [
                'nama' => 'Tiket Reguler',
                'deskripsi' => 'Tiket standar dengan fasilitas umum',
            ],
            [
                'nama' => 'Tiket VIP',
                'deskripsi' => 'Tiket premium dengan fasilitas eksklusif dan prioritas akses',
            ],
            [
                'nama' => 'Tiket Early Bird',
                'deskripsi' => 'Tiket diskon untuk pembeli awal dengan harga lebih terjangkau',
            ],
            [
                'nama' => 'Tiket Family Package',
                'deskripsi' => 'Paket tiket khusus untuk keluarga dengan diskon khusus',
            ],
        ];

        foreach ($tipeTickets as $tipeTicket) {
            TipeTicket::create($tipeTicket);
        }
    }
}
