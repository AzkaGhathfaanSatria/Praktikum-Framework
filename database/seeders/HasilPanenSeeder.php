<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HasilPanenSeeder extends Seeder
{
    public function run()
    {
        DB::table('hasil_panens')->insert([
            [
                'nama_komoditas' => 'Padi',
                'jumlah_kg' => 1000,
                'tanggal_panen' => '2024-05-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_komoditas' => 'Jagung',
                'jumlah_kg' => 500,
                'tanggal_panen' => '2024-05-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_komoditas' => 'Kedelai',
                'jumlah_kg' => 300,
                'tanggal_panen' => '2024-05-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}