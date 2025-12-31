@extends('layouts.app')

@section('content')
<div class="max-w-[1400px] mx-auto px-8 md:px-16 lg:px-24 py-16">
    <div class="max-w-3xl mx-auto"> <a href="{{ route('posts.index') }}" class="text-sm text-gray-400 hover:text-green-700 flex items-center mb-10 transition">
            <span class="mr-2">←</span> Kembali ke Garden
        </a>

        <div class="flex items-center space-x-3 text-[11px] uppercase tracking-[0.2em] text-gray-400 mb-6 font-bold">
            <span class="px-2 py-0.5 border border-gray-200 rounded">{{ $post->type }}</span>
            <span>•</span>
            <span class="text-green-600">{{ $post->status }}</span>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold text-[#1a1a1a] leading-[1.1] mb-8">
            {{ $post->title }}
        </h1>

        <div class="mt-12">
            @if($post->type == 'video')
                <div class="aspect-video w-full rounded-2xl overflow-hidden bg-black shadow-2xl mb-10">
                    <iframe class="w-full h-full" src="{{ $post->embed_url }}" frameborder="0" allowfullscreen></iframe>
                </div>
            @elseif($post->type == 'social_embed')
                <div class="flex justify-center mb-10 overflow-hidden rounded-2xl border border-gray-100 p-4 bg-white">
                    {!! $post->embed_url !!}
                </div>
            @endif

            <div class="prose prose-lg prose-green max-w-none text-[#333] leading-relaxed">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>

        <section class="mt-24 border-t border-gray-100 pt-16">
            <h3 class="text-2xl font-bold text-[#1a1a1a] mb-8 font-serif italic">Diskusi</h3>
            
            <form action="#" method="POST" class="mb-12">
                @csrf
                <textarea class="w-full bg-gray-50 border-none rounded-2xl p-6 focus:ring-2 focus:ring-green-100 transition text-sm" 
                          placeholder="Tulis pemikiranmu di sini..." rows="4"></textarea>
                <button type="submit" class="mt-4 px-8 py-3 bg-[#1a1a1a] text-white rounded-full text-sm font-bold hover:bg-green-800 transition">
                    Kirim Komentar
                </button>
            </form>

            <div class="space-y-10">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex-shrink-0"></div>
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="font-bold text-sm">Guest User</span>
                            <span class="text-[10px] text-gray-400 uppercase tracking-tighter">Dec 2025</span>
                        </div>
                        <p class="text-gray-600 text-[15px] leading-relaxed">Catatan yang sangat bagus! Membantu saya memahami routing di Cisco.</p>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection