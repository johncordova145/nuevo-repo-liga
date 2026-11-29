@extends('layouts.fiba')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <a href="{{ route('news.index') }}" class="inline-flex items-center text-sm text-yellow-400 hover:underline mb-6">
        ← Volver a todas las noticias
    </a>

    <article class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-xl">
        @if($article->image_url)
            <div class="w-full h-72 md:h-96 bg-slate-800">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 md:p-10">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400 mb-3">
                <span class="px-2.5 py-1 rounded bg-yellow-500/20 text-yellow-400 font-bold uppercase">Comunicado Oficial</span>
                <span>Publicado el {{ optional($article->published_at)->format('d/m/Y H:i') }}</span>
                <span>• Por {{ $article->author->name ?? 'Comisión de Prensa' }}</span>
            </div>

            <h1 class="text-2xl md:text-4xl font-extrabold text-white leading-tight mb-4">
                {{ $article->title }}
            </h1>

            @if($article->excerpt)
                <p class="text-base md:text-lg text-yellow-100/90 font-medium border-l-4 border-yellow-400 pl-4 mb-6">
                    {{ $article->excerpt }}
                </p>
            @endif

            <div class="prose prose-invert max-w-none text-gray-200 leading-relaxed space-y-4 whitespace-pre-line">
                {{ $article->content }}
            </div>
        </div>
    </article>

    @if($related->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-lg font-bold text-yellow-400 uppercase tracking-wider mb-4">Otras noticias recientes</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($related as $rel)
                    <a href="{{ route('news.show', $rel->slug) }}"
                       class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-yellow-500/50 transition block">
                        <div class="text-xs text-gray-400 mb-1">{{ optional($rel->published_at)->format('d/m/Y') }}</div>
                        <div class="font-bold text-sm text-white line-clamp-2">{{ $rel->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
