<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin UAS',
                'password' => Hash::make('admin123'),
            ]
        );

        $samples = [
            [
                'id_campaign' => 'CMP-001',
                'gambar' => null,
                'nama_produk' => 'Sepatu Lari EcoRunner',
                'platform' => 'Instagram Ads',
                'durasi' => '14 Hari',
                'biaya' => 2500000,
            ],
            [
                'id_campaign' => 'CMP-002',
                'gambar' => null,
                'nama_produk' => 'Kopi Susu Gula Aren',
                'platform' => 'TikTok Ads',
                'durasi' => '7 Hari',
                'biaya' => 1500000,
            ],
            [
                'id_campaign' => 'CMP-003',
                'gambar' => null,
                'nama_produk' => 'Tumbler Stainless 500ml',
                'platform' => 'Google Ads',
                'durasi' => '30 Hari',
                'biaya' => 4200000,
            ],
        ];

        foreach ($samples as $item) {
            Campaign::updateOrCreate(
                ['id_campaign' => $item['id_campaign']],
                $item
            );
        }
    }
}