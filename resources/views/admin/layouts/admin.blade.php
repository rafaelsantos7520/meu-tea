<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel Admin') — Meu Mundo TEA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
    <style>
        body { font-family: 'Lato', ui-sans-serif, system-ui, sans-serif; background: #F4F6FB; color: #191C21; }
        h1, h2, h3, .font-display { font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="w-full border-b border-slate-200 bg-white lg:w-64 lg:shrink-0 lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-4 lg:border-b lg:border-slate-100">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#004D99] text-sm font-bold text-white">TEA</span>
                    <div>
                        <span class="font-display block text-base font-bold leading-tight text-[#191C21]">Meu Mundo TEA</span>
                        <span class="block text-[11px] text-slate-500">Painel Admin</span>
                    </div>
                </a>
                <button type="button" onclick="document.getElementById('admin-nav').classList.toggle('hidden')" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-slate-700 lg:hidden">
                    Menu
                </button>
            </div>

            <nav id="admin-nav" class="hidden space-y-1 px-3 py-3 lg:block">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-[#E8F1FC] text-[#004D99]' : 'text-slate-600 hover:bg-slate-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-bold {{ request()->routeIs('admin.articles.*') ? 'bg-[#E8F1FC] text-[#004D99]' : 'text-slate-600 hover:bg-slate-50' }}">
                    Artigos &amp; Notícias TEA
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-bold {{ request()->routeIs('admin.users.*') ? 'bg-[#E8F1FC] text-[#004D99]' : 'text-slate-600 hover:bg-slate-50' }}">
                    Usuários cadastrados
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-bold {{ request()->routeIs('admin.notifications.*') ? 'bg-[#E8F1FC] text-[#004D99]' : 'text-slate-600 hover:bg-slate-50' }}">
                    Notificações
                </a>

                <div class="my-3 border-t border-slate-100 pt-3">
                    <a href="/" target="_blank" class="block rounded-xl px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 hover:text-slate-800">
                        Ver site público ↗
                    </a>
                    <a href="/docs/api" target="_blank" class="block rounded-xl px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 hover:text-slate-800">
                        Documentação da API ↗
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-left text-xs font-bold text-slate-600 hover:bg-red-50 hover:text-red-700">
                        Sair ({{ auth()->user()->name }})
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-5 sm:p-8">
            <div class="mx-auto max-w-5xl">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
