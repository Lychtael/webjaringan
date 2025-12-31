<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class GardenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Garden',
            'email' => 'admin@garden.com',
            'password' => Hash::make('password123'), // Password untuk login nanti
        ]);
        // 1. Buat Beberapa Tag
        $tagMikrotik = Tag::create(['name' => 'Mikrotik', 'slug' => 'mikrotik']);
        $tagCisco = Tag::create(['name' => 'Cisco', 'slug' => 'cisco']);
        $tagWireless = Tag::create(['name' => 'Wireless', 'slug' => 'wireless']);
    
        // 2. Contoh Post Artikel
        $p1 = Post::create([
            'title' => 'Filosofi Belajar Jaringan Secara Otodidak',
            'slug' => 'filosofi-belajar-jaringan',
            'type' => 'article',
            'status' => 'evergreen',
            'content' => 'Belajar jaringan bukan cuma soal hafal command...',
            'user_id' => 1
        ]);
        $p1->tags()->attach([$tagMikrotik->id, $tagCisco->id]);
    
        // 3. Contoh Post Video YouTube
        $p2 = Post::create([
            'title' => 'Lab: Konfigurasi OSPF Mikrotik ke Cisco',
            'slug' => 'lab-ospf-mikrotik-cisco',
            'type' => 'video',
            'status' => 'sapling',
            'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', // Ganti ID video beneran nanti
            'content' => 'Video simulasi routing dinamis di GNS3.',
            'user_id' => 1
        ]);
        $p2->tags()->attach([$tagMikrotik->id, $tagCisco->id]);
    
        // 4. Contoh Post IG Embed
        $p3 = Post::create([
            'title' => 'Setup Homelab Minimalis 2024',
            'slug' => 'homelab-minimalis',
            'type' => 'social_embed',
            'status' => 'seed',
            'embed_url' => '<blockquote class="instagram-media" ...></blockquote>', // Copy code embed IG
            'content' => 'Penampakan rackmount di kamar.',
            'user_id' => 1
        ]);
        $p3->tags()->attach([$tagWireless->id]);
    }
}
