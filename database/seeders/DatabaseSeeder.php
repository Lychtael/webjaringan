<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        \App\Models\Post::create([
            'title' => 'Cara Setup VLAN di Switch Layer 3 buat Pemula',
            'slug' => 'cara-setup-vlan-l3',
            'type' => 'article',
            'status' => 'evergreen',
            'content' => 'Ini adalah konten artikel tentang VLAN...',
            'user_id' => 1, // Pastikan sudah ada user ID 1
        ]);
        
        \App\Models\Post::create([
            'title' => 'Review Router Murah buat OpenWRT',
            'slug' => 'review-router-openwrt',
            'type' => 'video',
            'status' => 'sapling',
            'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'Penjelasan singkat video review.',
            'user_id' => 1,
        ]);
    }
}
