<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Menampilkan semua catatan di halaman depan (Index)
     */
    public function index(Request $request)
    {
        $query = Post::with('tags')->latest();
    
        // Fitur Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
    
        // Fitur Sorting/Filter Tipe (Video, Post, Article)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
    
        // Fitur Filter berdasarkan Tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }
    
        $posts = $query->get();
        
        // Ambil semua tag untuk ditampilkan di sidebar/filter
        $allTags = \App\Models\Tag::all(); 
    
        return view('posts.index', compact('posts', 'allTags'));
    }

    /**
     * Menampilkan detail isi catatan (Show)
     */
    public function show($slug)
    {
        // Cari postingan berdasarkan slug (URL cantik)
        $post = Post::where('slug', $slug)->firstOrFail();

        return view('posts.show', compact('post'));
    }
}