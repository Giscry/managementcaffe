<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PesananModel;
use Illuminate\Support\Carbon;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            PesananModel::create([
                'nama' => 'Pelanggan ' . $i,
                'no_meja' => rand(1, 10),
                'total_harga' => rand(20000, 100000),
                'status' => 'selesai',
                'dibayar' => 1,
                'created_at' => Carbon::now()->subDays(rand(0, 30))
            ]);
        }
    }
}
