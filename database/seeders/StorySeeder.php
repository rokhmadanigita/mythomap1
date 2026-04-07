<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Story;

class StorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Story::create([
            'title' => 'Legenda Nyi Roro Kidul',
            'country' => 'Indonesia',
            'category' => 'mitologi',
            'description' => 'Dewi laut selatan yang dipercaya menguasai ombak dan memberikan berkah kepada nelayan.',
            'latitude' => -8.5833,
            'longitude' => 115.2167,
        ]);

        Story::create([
            'title' => 'Misteri Gunung Tangkuban Perahu',
            'country' => 'Indonesia',
            'category' => 'folklore',
            'description' => 'Kisah Sangkuriang yang menyebabkan terjadinya gunung seperti perahu terbalik.',
            'latitude' => -6.7652,
            'longitude' => 107.4874,
        ]);

        Story::create([
            'title' => 'Legenda Jembatan Akar',
            'country' => 'Indonesia',
            'category' => 'urban legend',
            'description' => 'Jembatan hidup yang terbuat dari akar pohon dan dipercaya memberi keselamatan kepada pejalan kaki.',
            'latitude' => 1.3281,
            'longitude' => 109.9780,
        ]);
    }
}
