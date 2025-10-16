<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'image_path' => json_encode([
                'banners/banner1.jpg',
                'banners/banner2.png',
                'banners/banner3.webp'
            ]),
            'alt_text'   => 'KU Science & Engineering Banner',
            'link_url'   => 'https://www.ku.ac.th',
            'start_date' => now()->toDateString(),
            'end_date'   => now()->addDays(30)->toDateString(),
            'is_active'  => true,
        ]);

        Banner::create([
            'image_path' => json_encode([
                'banners/event1.jpg',
                'banners/event2.jpg'
            ]),
            'alt_text'   => 'กิจกรรมพิเศษ คณะวิทยาศาสตร์และวิศวกรรมศาสตร์',
            'link_url'   => 'https://news.ku.ac.th',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date'   => now()->addDays(10)->toDateString(),
            'is_active'  => true,
        ]);
    }
}
