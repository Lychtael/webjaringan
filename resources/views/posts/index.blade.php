@extends('layouts.app')

@section('content')
<div class="max-w-[1400px] mx-auto px-8 md:px-16 lg:px-24 py-16">
    
    <div class="flex flex-col lg:flex-row gap-20">
        
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="sticky top-10 space-y-12">
                <form action="{{ route('posts.index') }}" method="GET">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Search</h3>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari catatan..." 
                               class="w-full bg-transparent border-b border-gray-200 py-2 focus:border-green-600 focus:outline-none transition-colors text-sm">
                        @if(request('search'))
                            <a href="{{ route('posts.index') }}" class="absolute right-0 top-2 text-gray-400 hover:text-red-500">×</a>
                        @endif
                    </div>
                </form>

                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Filter by Type</h3>
                    <ul class="space-y-3 text-[15px] text-gray-600 font-medium">
                        <li>
                            <a href="{{ route('posts.index') }}" class="{{ !request('type') ? 'text-green-700' : '' }} hover:text-green-700 transition flex items-center">
                                <span class="w-2 h-2 rounded-full bg-current mr-2 {{ !request('type') ? 'opacity-100' : 'opacity-0' }}"></span>
                                All Notes
                            </a>
                        </li>
                        <li><a href="/?type=article" class="{{ request('type') == 'article' ? 'text-green-700' : '' }} hover:text-green-700 transition">📄 Articles</a></li>
                        <li><a href="/?type=video" class="{{ request('type') == 'video' ? 'text-green-700' : '' }} hover:text-green-700 transition">🎬 Video Labs</a></li>
                        <li><a href="/?type=social_embed" class="{{ request('type') == 'social_embed' ? 'text-green-700' : '' }} hover:text-green-700 transition">📱 Social Posts</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Top Tags</h3>
                    <div class="flex flex-wrap gap-x-4 gap-y-2">
                        @foreach($allTags as $tag)
                            <a href="/?tag={{ $tag->slug }}" class="text-sm {{ request('tag') == $tag->slug ? 'text-green-700 font-bold' : 'text-gray-400' }} hover:text-green-700 italic transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-16">
                @forelse($posts as $post)
                <article class="group relative flex flex-col items-start">
                    <div class="flex items-center space-x-3 text-[10px] uppercase tracking-widest text-gray-400 mb-4 font-bold">
                        <span class="flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $post->status == 'evergreen' ? 'bg-green-500' : ($post->status == 'sapling' ? 'bg-yellow-400' : 'bg-blue-400') }}"></span>
                            {{ $post->status }}
                        </span>
                        <span>/</span>
                        <span>{{ $post->created_at->format('M Y') }}</span>
                    </div>

                    @auth
                        <a href="{{ route('post.show', $post->slug) }}" class="block">
                            <h2 class="text-2xl font-semibold leading-tight text-[#1a1a1a] group-hover:text-green-700 transition-colors mb-3">
                                {{ $post->title }}
                            </h2>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block">
                            <h2 class="text-2xl font-semibold leading-tight text-gray-400 group-hover:text-green-700 transition-colors mb-3 flex items-center">
                                <span class="mr-2">🔒</span> {{ $post->title }}
                            </h2>
                        </a>
                    @endauth

                    <p class="text-[#666] leading-relaxed text-[15px] mb-6 line-clamp-3">
                        {{ Str::limit(strip_tags($post->content), 140) }}
                    </p>

                    <div class="mt-auto">
                        <span class="text-[9px] px-2 py-1 bg-gray-100 rounded text-gray-500 font-black uppercase tracking-widest">{{ $post->type }}</span>
                    </div>
                </article>
                @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-gray-100 rounded-2xl">
                    <p class="text-gray-400 italic">Belum ada catatan yang ditemukan...</p>
                    <a href="/" class="text-green-700 text-sm mt-4 inline-block underline">Lihat semua catatan</a>
                </div>
                @endforelse
            </div>
        </main>

    </div>
</div>
@endsection