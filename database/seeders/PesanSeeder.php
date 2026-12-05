<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pesan_kontak')->insert([
            [
                'nama' => 'Andi Saputra',
                'email' => 'andi@gmail.com',
                'pesan' => 'Saya ingin mengetahui informasi lebih lanjut mengenai layanan yang tersedia.',
                'status' => 'belum_dibaca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Rahma',
                'email' => 'siti@gmail.com',
                'pesan' => 'Apakah layanan ini tersedia untuk wilayah Probolinggo?',
                'status' => 'sudah_dibaca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'pesan' => 'Saya tertarik untuk bekerja sama dan ingin mengetahui prosedurnya.',
                'status' => 'dibalas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dewi Anggraini',
                'email' => 'dewi@gmail.com',
                'pesan' => 'Terima kasih atas pelayanan yang diberikan. Sangat membantu.',
                'status' => 'sudah_dibaca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rizky Pratama',
                'email' => 'rizky@gmail.com',
                'pesan' => 'Bagaimana cara menghubungi admin untuk konsultasi lebih lanjut?',
                'status' => 'belum_dibaca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
