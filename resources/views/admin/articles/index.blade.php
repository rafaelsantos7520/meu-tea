@extends('admin.layouts.admin')

@section('title', 'Artigos TEA')

@section('content')
    @php
        $topicLabels = [
            'voce-sabia' => 'Você sabia?',
            'direitos' => 'Direitos e Leis',
            'tratamentos' => 'Tratamentos',
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-[#191C21]">Artigos &amp; Notícias TEA</h1>
            <p class="mt-1 text-sm text-slate-500">Gerencie os conteúdos exibidos na aba Notícias e nos destaques da Home.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="rounded-xl bg-[#004D99] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#003d7a]">
            + Novo artigo
        </a>
    </div>

    <form method="GET" action="{{ route('admin.articles.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por título ou resumo..." class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm sm:w-72">
        <select name="topic" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <option value="">Todos os tópicos</option>
            @foreach ($topics as $t)
                <option value="{{ $t->value }}" @selected($selectedTopic === $t->value)>{{ $topicLabels[$t->value] ?? $t->value }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Filtrar</button>
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Tópico</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Destaque</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <p class="font-bold text-[#191C21]">{{ $article->title }}</p>
                                <p class="text-xs text-slate-500">{{ $article->read_time_minutes }} min de leitura</p>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-600">
                                {{ $topicLabels[$article->topic->value] ?? $article->topic->value }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $article->published_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $article->published_at ? 'Publicado' : 'Rascunho' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                {{ $article->is_featured ? 'Sim' : 'Não' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-bold text-[#004D99] hover:underline">Editar</a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Remover este artigo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Nenhum artigo encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
@endsection
