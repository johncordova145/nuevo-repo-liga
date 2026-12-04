@extends('layouts.fiba')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 border-b border-slate-800 pb-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs font-bold uppercase tracking-widest">
                Sala de Prensa Oficial • F.D.P.B.
            </span>
            <h1 class="text-3xl font-extrabold text-white mt-3">NOTICIAS Y COMUNICADOS</h1>
            <p class="text-gray-400 text-sm mt-1">Actualidad del Campeonato Distrital de Basketball Abancay, resultados y Etapa Macrorregional.</p>
        </div>

        <form action="{{ route('news.index') }}" method="GET" class="flex gap-2 w-full md:w-80">
            <input type="text" name="q" value="{{ $search ?? '' }}"
                   placeholder="Buscar noticia..."
                   class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-yellow-400">
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-bold text-sm">
                Buscar
            </button>
        </form>
    </div>

    @if($news->isEmpty())
        <div class="p-10 rounded-2xl bg-slate-900 border border-slate-800 text-center text-gray-400">
            No se encontraron noticias publicadas{{ !empty($search) ? ' para "' . $search . '"' : '' }}.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($news as $item)
                <article class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden flex flex-col hover:border-yellow-500/50 transition">
                    <a href="{{ route('news.show', $item->slug) }}" class="block h-48 bg-slate-800 overflow-hidden">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-800 to-slate-950 text-yellow-400 font-extrabold text-sm tracking-wider">
                                LIGA BASKETBALL ABANCAY
                            </div>
                        @endif
                    </a>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="text-xs text-yellow-400 font-semibold mb-2">
                                {{ optional($item->published_at)->format('d/m/Y') }}
                            </div>
                            <h2 class="text-lg font-bold text-white leading-snug mb-2">
                                <a href="{{ route('news.show', $item->slug) }}" class="hover:text-yellow-400 transition">
                                    {{ $item->title }}
                                </a>
                            </h2>
                            <p class="text-sm text-gray-400 line-clamp-3">
                                {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 130) }}
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-xs text-gray-500">{{ $item->author->name ?? 'Prensa Liga Abancay' }}</span>
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold text-yellow-400 hover:underline">
                                Leer nota →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            @if(method_exists($news, 'links')) {{ $news->links() }} @endif
        </div>
    @endif
</div>
@endsection
