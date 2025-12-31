<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // contoh: /post/cara-setup-vlan
            
            // Jenis Konten: 'article', 'video', 'social_embed'
            $table->string('type')->default('article'); 
            
            // Status ala Digital Garden
            $table->enum('status', ['seed', 'sapling', 'evergreen'])->default('seed');
    
            // Isi utama (Markdown atau HTML untuk artikel)
            $table->longText('content')->nullable(); 
    
            // Untuk menyimpan link embed (YouTube/TikTok/IG)
            $table->text('embed_url')->nullable(); 
    
            // Opsional: Gambar sampul
            $table->string('cover_image')->nullable(); 
    
            // Foreign Key ke user (Admin yang posting)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
    
            $table->timestamps();
        });
    
        // Tabel untuk Tag (karena satu postingan bisa banyak tag)
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    
        // Pivot table untuk menghubungkan Post dan Tag
        Schema::create('post_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
        });
    }
};
