<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PesanKontak;

class PesanKontakSeeder extends Seeder
{
    public function run(): void
    {
        PesanKontak::create([
            'nama' => 'Andi',
            'email' => 'andi@gmail.com',
            'pesan' => 'Saya ingin bekerja sama.',
        ]);

        PesanKontak::create([
            'nama' => 'Budi',
            'email' => 'budi@gmail.com',
            'pesan' => 'Saya ingin bertanya tentang layanan Anda.',
        ]);

        PesanKontak::create([
            'nama' => 'Siti',
            'email' => 'siti@gmail.com',
            'pesan' => 'Terima kasih atas informasinya.',
        ]);
    }
}
