@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-[#191C21]">Visão geral</h1>
            <p class="mt-1 text-sm text-slate-500">Resumo do aplicativo Meu Mundo TEA.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="rounded-xl bg-[#004D99] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#003d7a]">
            + Novo artigo TEA
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Usuários</p>
            <p class="font-display mt-2 text-3xl font-bold text-[#004D99]">{{ $stats['users'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Crianças</p>
            <p class="font-display mt-2 text-3xl font-bold text-[#006A61]">{{ $stats['children'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Artigos publicados</p>
            <p class="font-display mt-2 text-3xl font-bold text-[#191C21]">{{ $stats['published_articles'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $stats['draft_articles'] }} rascunho(s)</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Compromissos</p>
            <p class="font-display mt-2 text-3xl font-bold text-[#191C21]">{{ $stats['appointments'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <!-- Últimos usuários -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold">Últimos cadastros</h2>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-[#004D99] hover:underline">Ver todos</a>
            </div>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recentUsers as $user)
                    <a href="{{ route('admin.users.show', $user) }}" class="flex items-center justify-between py-3 hover:bg-slate-50">
                        <div>
                            <p class="text-sm font-bold text-[#191C21]">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">
                            {{ $user->children_count }} {{ $user->children_count === 1 ? 'criança' : 'crianças' }}
                        </span>
                    </a>
                @empty
                    <p class="py-4 text-sm text-slate-500">Nenhum usuário cadastrado ainda.</p>
                @endforelse
            </div>
        </section>

        <!-- Últimos artigos -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold">Artigos recentes</h2>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-[#004D99] hover:underline">Gerenciar</a>
            </div>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recentArticles as $article)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#191C21]">{{ $article->title }}</p>
                            <p class="text-xs text-slate-500">{{ $article->topic->value }} · {{ $article->read_time_minutes }} min</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $article->published_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $article->published_at ? 'Publicado' : 'Rascunho' }}
                        </span>
                    </a>
                @empty
                    <p class="py-4 text-sm text-slate-500">Nenhum artigo cadastrado ainda.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
