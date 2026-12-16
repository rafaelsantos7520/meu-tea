<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Meu Mundo TEA</title>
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
        h1, .font-display { font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#004D99] text-sm font-bold text-white">TEA</span>
            <div>
                <h1 class="font-display text-xl font-bold text-[#191C21]">Painel Administrativo</h1>
                <p class="text-xs text-slate-500">Meu Mundo TEA</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Senha</label>
                <input id="password" type="password" name="password" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Manter conectado
            </label>

            <button type="submit" class="w-full rounded-xl bg-[#004D99] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#003d7a]">
                Entrar no painel
            </button>
        </form>
    </div>
</body>
</html>
