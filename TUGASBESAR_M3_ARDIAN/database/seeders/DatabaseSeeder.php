<?php

namespace Database\Seeders;

use App\Models\PaketRental;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@rental.test'],
            ['name' => 'Admin Rental', 'password' => 'password123']   
        );

        $paket = [
            [
                'nama_paket'  => 'Paket Hemat Weekend',
                'jenis_paket' => 'Lepas Kunci',
                'durasi'      => 2,
                'harga'       => 350000,
                'fasilitas'   => ['Asuransi'],
                'ketentuan'   => 'Wajib menyerahkan KTP dan SIM A asli. Denda keterlambatan Rp 50.000 per jam.',
            ],
            [
                'nama_paket'  => 'Paket Keluarga',
                'jenis_paket' => 'All-in',
                'durasi'      => 3,
                'harga'       => 1500000,
                'fasilitas'   => ['Sopir', 'BBM', 'Asuransi'],
                'ketentuan'   => 'Maksimal 7 penumpang. Pemakaian 12 jam per hari, lebih dari itu dikenakan biaya overtime.',
            ],
            [
                'nama_paket'  => 'Paket Mudik Jawa-Bali',
                'jenis_paket' => 'Luar Kota',
                'durasi'      => 7,
                'harga'       => 4200000,
                'fasilitas'   => ['Sopir', 'BBM', 'Tol & Parkir'],
                'ketentuan'   => 'Biaya penginapan sopir ditanggung penyewa. Wajib konfirmasi rute 2 hari sebelum berangkat.',
            ],
        ];

        foreach ($paket as $p) {
            PaketRental::firstOrCreate(['nama_paket' => $p['nama_paket']], $p);
        }
    }
}
