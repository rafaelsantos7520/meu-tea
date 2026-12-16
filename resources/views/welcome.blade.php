<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meu Mundo TEA — Aplicativo para a rotina de crianças com autismo</title>
    <meta name="description" content="Agenda de terapias, controle de medicações, exames e diário de evolução para famílias de crianças com TEA. Em breve na Google Play e na App Store.">
    <meta property="og:title" content="Meu Mundo TEA">
    <meta property="og:description" content="Terapias, remédios, exames e o dia a dia da criança em um só lugar.">
    <meta property="og:image" content="{{ url('/images/hero.jpg') }}">
    <meta name="theme-color" content="#F4EFE6">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        :root {
            --paper: #F4EFE6;
            --ink: #1B1A17;
            --ink-2: #5B564D;
            --line: #D9D1C3;
            --blue: #1D4F91;
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Schibsted Grotesk', ui-sans-serif, system-ui, sans-serif;
            background: var(--paper);
            color: var(--ink);
        }

        .rise { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
        .rise-2 { animation-delay: .12s; }
        .rise-3 { animation-delay: .24s; }
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); }
        .reveal.on { opacity: 1; transform: none; }

        .photo { overflow: hidden; }
        .photo img { transition: transform .8s cubic-bezier(.2,.8,.2,1); }
        .photo:hover img { transform: scale(1.025); }

        .link-line { background: linear-gradient(currentColor, currentColor) 0 100% / 0 1px no-repeat; transition: background-size .3s ease; }
        .link-line:hover { background-size: 100% 1px; }

        .store { transition: transform .15s ease; }
        .store:active { transform: scale(.98); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .rise, .reveal { animation: none; opacity: 1; transform: none; transition: none; }
            .photo img { transition: none; }
        }
    </style>
</head>
<body class="antialiased">

<header class="absolute inset-x-0 top-0 z-20">
    <div class="mx-auto flex max-w-[1280px] items-center justify-between px-6 py-6 sm:px-10">
        <a href="/" class="text-lg font-extrabold tracking-tight">Meu Mundo TEA</a>
        <nav class="flex items-center gap-7 text-sm font-medium">
            <a href="#o-que-faz" class="link-line hidden sm:inline">O que faz</a>
            <a href="#baixar" class="link-line">Baixar</a>
        </nav>
    </div>
</header>

<main>
    <!-- 1. Hero -->
    <section class="mx-auto grid min-h-[100svh] max-w-[1280px] items-end gap-10 px-6 pb-14 pt-28 sm:px-10 lg:grid-cols-12 lg:gap-14 lg:pb-16">
        <div class="lg:col-span-5">
            <h1 class="rise text-[2.5rem] font-extrabold leading-[1.02] tracking-[-0.03em] sm:text-6xl lg:text-[4.25rem]">
                A rotina de uma criança com autismo cabe em um aplicativo.
            </h1>
            <p class="rise rise-2 mt-6 max-w-md text-lg leading-relaxed text-[var(--ink-2)]">
                Terapias, remédios, exames e o diário do dia. Tudo no celular de quem cuida, sem papel solto e sem procurar no grupo da família.
            </p>

            <div class="rise rise-3 mt-9 flex flex-wrap gap-3">
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-lg bg-[var(--ink)] px-5 text-[var(--paper)] opacity-90">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] opacity-70">Em breve na</span><span class="block text-base font-semibold">Google Play</span></span>
                </span>
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-lg border border-[var(--ink)] px-5 opacity-90">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] text-[var(--ink-2)]">Em breve na</span><span class="block text-base font-semibold">App Store</span></span>
                </span>
            </div>
        </div>

        <div class="rise rise-2 lg:col-span-7">
            <div class="photo rounded-2xl">
                <img src="/images/hero.jpg" alt="Mãe sentada no tapete da sala observando o filho alinhar carrinhos de madeira" class="aspect-[4/3] w-full object-cover" width="1248" height="832" fetchpriority="high">
            </div>
        </div>
    </section>

    <!-- 2. Terapias -->
    <section id="o-que-faz" class="border-t border-[var(--line)]">
        <div class="mx-auto grid max-w-[1280px] items-center gap-12 px-6 py-24 sm:px-10 lg:grid-cols-12 lg:gap-20 lg:py-32">
            <div class="reveal order-2 lg:order-1 lg:col-span-6">
                <p class="text-sm font-semibold text-[var(--blue)]">Agenda</p>
                <h2 class="mt-3 text-4xl font-extrabold leading-[1.05] tracking-[-0.025em] sm:text-5xl">
                    Cada terapia no dia e na hora certos.
                </h2>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-[var(--ink-2)]">
                    Fono na segunda, terapia ocupacional na quarta, neuropediatra no mês que vem. Cadastre uma vez e o app avisa antes de cada sessão, sem alarme que assusta.
                </p>
                <ul class="mt-8 max-w-lg divide-y divide-[var(--line)] border-y border-[var(--line)] text-base">
                    <li class="flex justify-between py-3.5"><span>Fonoaudiologia</span><span class="text-[var(--ink-2)]">Seg · 09:30</span></li>
                    <li class="flex justify-between py-3.5"><span>Terapia ocupacional</span><span class="text-[var(--ink-2)]">Qua · 14:30</span></li>
                    <li class="flex justify-between py-3.5"><span>Psicologia</span><span class="text-[var(--ink-2)]">Sex · 15:00</span></li>
                </ul>
            </div>
            <div class="reveal order-1 lg:order-2 lg:col-span-6">
                <div class="photo rounded-2xl">
                    <img src="/images/terapia.jpg" alt="Terapeuta ajudando uma menina que brinca com areia cinética em uma sala de terapia" class="aspect-[3/4] w-full object-cover" loading="lazy" width="896" height="1200">
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Remédios -->
    <section class="border-t border-[var(--line)] bg-[var(--ink)] text-[var(--paper)]">
        <div class="mx-auto grid max-w-[1280px] items-center gap-12 px-6 py-24 sm:px-10 lg:grid-cols-12 lg:gap-20 lg:py-32">
            <div class="reveal lg:col-span-5">
                <div class="photo rounded-2xl">
                    <img src="/images/noite.jpg" alt="Pai na cozinha à noite conferindo a medicação do filho no celular" class="aspect-[3/4] w-full object-cover" loading="lazy" width="896" height="1200">
                </div>
            </div>
            <div class="reveal lg:col-span-7">
                <p class="text-sm font-semibold text-[#9DBCE6]">Saúde</p>
                <h2 class="mt-3 text-4xl font-extrabold leading-[1.05] tracking-[-0.025em] sm:text-5xl">
                    A dose das oito foi dada? O app sabe.
                </h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-[#C9C3B6]">
                    Marque cada dose como tomada e qualquer pessoa da casa vê o mesmo. Receitas, alergias e resultados de exames ficam guardados no mesmo lugar, prontos para a próxima consulta.
                </p>
                <dl class="mt-10 grid max-w-xl grid-cols-2 gap-x-8 gap-y-6 border-t border-white/15 pt-8">
                    <div><dt class="text-sm text-[#9C9689]">Medicações</dt><dd class="mt-1 text-lg font-semibold">Doses e horários</dd></div>
                    <div><dt class="text-sm text-[#9C9689]">Exames</dt><dd class="mt-1 text-lg font-semibold">Laudos e receitas</dd></div>
                    <div><dt class="text-sm text-[#9C9689]">Crescimento</dt><dd class="mt-1 text-lg font-semibold">Peso e altura</dd></div>
                    <div><dt class="text-sm text-[#9C9689]">Alergias</dt><dd class="mt-1 text-lg font-semibold">Sempre à vista</dd></div>
                </dl>
            </div>
        </div>
    </section>

    <!-- 4. Diário -->
    <section class="border-t border-[var(--line)]">
        <div class="mx-auto max-w-[1280px] px-6 py-24 sm:px-10 lg:py-32">
            <div class="reveal photo rounded-2xl">
                <img src="/images/maos.jpg" alt="Mão de uma mãe segurando a mão do filho sobre uma mesa, ao lado de um calendário semanal" class="aspect-[16/8] w-full object-cover" loading="lazy" width="1248" height="832">
            </div>
            <div class="mt-14 grid gap-8 lg:grid-cols-12 lg:gap-20">
                <h2 class="reveal text-4xl font-extrabold leading-[1.05] tracking-[-0.025em] sm:text-5xl lg:col-span-6">
                    Um diário para guardar o que importa.
                </h2>
                <div class="reveal lg:col-span-6">
                    <p class="max-w-lg text-lg leading-relaxed text-[var(--ink-2)]">
                        Dormiu a noite toda. Comeu um alimento novo. Teve um dia difícil com barulho. Anote em segundos e mostre o histórico para os terapeutas, em vez de tentar lembrar tudo na hora da consulta.
                    </p>
                    <p class="mt-5 max-w-lg text-lg leading-relaxed text-[var(--ink-2)]">
                        E quando sobrar um tempo, leia artigos sobre terapias, direitos e rotina, escolhidos para famílias de crianças com TEA.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Baixar -->
    <section id="baixar" class="border-t border-[var(--line)] bg-[var(--blue)] text-white">
        <div class="mx-auto max-w-[1280px] px-6 py-24 sm:px-10 lg:py-32">
            <h2 class="reveal max-w-3xl text-4xl font-extrabold leading-[1.02] tracking-[-0.03em] sm:text-6xl">
                Estamos terminando. Logo ele estará nas lojas.
            </h2>
            <p class="reveal mt-6 max-w-xl text-lg leading-relaxed text-white/80">
                O Meu Mundo TEA será gratuito para baixar no Android e no iPhone. Os botões abaixo passam a funcionar quando o app for publicado.
            </p>
            <div class="reveal mt-10 flex flex-wrap gap-3">
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-lg bg-white px-5 text-[var(--ink)] opacity-95">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] text-[var(--ink-2)]">Em breve na</span><span class="block text-base font-semibold">Google Play</span></span>
                </span>
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-lg border border-white px-5 opacity-95">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] text-white/75">Em breve na</span><span class="block text-base font-semibold">App Store</span></span>
                </span>
            </div>
        </div>
    </section>
</main>

<footer class="bg-[var(--ink)] text-[#C9C3B6]">
    <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-3 px-6 py-8 text-sm sm:flex-row sm:px-10">
        <p>Meu Mundo TEA</p>
        <p>
            <a href="/up" class="link-line">Status do serviço</a>
            <span class="mx-2 opacity-40">·</span>
            <a href="/docs/api" class="link-line">API</a>
        </p>
    </div>
</footer>

<script>
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('on'); }); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('on'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>
</body>
</html>
