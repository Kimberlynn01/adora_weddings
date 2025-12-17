<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FolderPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'plan' => 'basic',
                'package_name' => 'Paket Dasar',
                'package_desc' => 'Tamu Anda dapat melihat dan mengunggah ke galeri selama 3 bulan setelah acara.',
                'feature' => json_encode([
                    'Penyimpanan hingga 25GB (sekitar 5.000 foto / 3 jam video)',
                    'Foto dan video dalam resolusi asli',
                    'Tamu dapat melihat dan mengunduh secara individu',
                    'Unggah terbuka selama 3 bulan',
                    'Penyimpanan selama 3 bulan',
                ]),
                'price' => '230000',
                'storage' => '25GB',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'plan' => 'premium',
                'package_name' => 'Paket Premium',
                'package_desc' => 'Tamu dapat melihat foto/video tanpa batas dan penyimpanan selama 12 bulan setelah acara.',
                'feature' => json_encode([
                    'Unggah foto dan video tanpa batas',
                    'Unggahan dalam resolusi asli',
                    'Tamu dapat melihat dan mengunduh secara individu',
                    'Unggah terbuka selama 6 bulan',
                    'Penyimpanan selama 12 bulan',
                ]),
                'price' => '670000',
                'storage' => 'Unlimited',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('package')->insert($posts);
    }
}
