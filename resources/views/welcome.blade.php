<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meu Mundo TEA — O aplicativo da rotina de crianças com autismo</title>
    <meta name="description" content="Agenda de terapias, saúde e evolução, e notícias sobre TEA em um aplicativo feito para famílias. Em breve na Google Play e na App Store.">
    <meta property="og:title" content="Meu Mundo TEA">
    <meta property="og:description" content="Organize terapias, acompanhe a saúde e a evolução e leia conteúdos confiáveis sobre autismo.">
    <meta property="og:image" content="{{ url('/images/hero.jpg') }}">
    <meta name="theme-color" content="#FBF7EE">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        :root {
            --cream: #FBF7EE;
            --ink: #191C21;
            --ink-2: #4A4F5A;
            --blue: #004D99;
            --blue-soft: #E8F1FC;
            --teal: #006A61;
            --teal-soft: #DDF4EF;
            --amber: #9A5B00;
            --amber-soft: #FEF1D6;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Lato', ui-sans-serif, system-ui, sans-serif; background: var(--cream); color: var(--ink); }
        h1, h2, h3, .display { font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif; }

        .rise { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
        .rise-2 { animation-delay: .12s; }
        .rise-3 { animation-delay: .24s; }
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); }
        .reveal.on { opacity: 1; transform: none; }

        .frame { overflow: hidden; }
        .frame img { transition: transform .8s cubic-bezier(.2,.8,.2,1); }
        .frame:hover img { transform: scale(1.025); }

        @keyframes bob { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        .bob { animation: bob 6s ease-in-out infinite; }

        .store { transition: transform .15s ease; }
        .store:active { transform: scale(.98); }
        .link-line { background: linear-gradient(currentColor, currentColor) 0 100% / 0 1.5px no-repeat; transition: background-size .3s ease; }
        .link-line:hover { background-size: 100% 1.5px; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .rise, .reveal, .bob { animation: none; opacity: 1; transform: none; transition: none; }
            .frame img { transition: none; }
        }
    </style>
</head>
<body class="antialiased">

<header class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5 sm:px-8">
    <a href="/" class="display text-xl font-bold text-[var(--blue)]">Meu Mundo TEA</a>
    <nav class="flex items-center gap-6 text-sm font-bold text-[var(--ink-2)]">
        <a href="#recursos" class="link-line hidden sm:inline">Recursos</a>
        <a href="#baixar" class="link-line">Baixar</a>
    </nav>
</header>

<main>
    <!-- Hero -->
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-5 pb-16 pt-6 sm:px-8 lg:grid-cols-2 lg:gap-14 lg:pb-24 lg:pt-10">
        <div>
            <h1 class="rise display text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.4rem]">
                A rotina do seu filho com autismo, com mais calma.
            </h1>
            <p class="rise rise-2 mt-5 max-w-lg text-lg leading-relaxed text-[var(--ink-2)]">
                O Meu Mundo TEA é um aplicativo para mães, pais e cuidadores organizarem as terapias, acompanharem a saúde e a evolução da criança e lerem conteúdos confiáveis sobre autismo.
            </p>

            <div class="rise rise-3 mt-8 flex flex-wrap gap-3">
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-2xl bg-[var(--blue)] px-5 text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] opacity-80">Em breve na</span><span class="display block text-base font-semibold">Google Play</span></span>
                </span>
                <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-2xl border-2 border-[var(--blue)] px-5 text-[var(--blue)]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/></svg>
                    <span class="leading-tight"><span class="block text-[11px] opacity-80">Em breve na</span><span class="display block text-base font-semibold">App Store</span></span>
                </span>
            </div>
        </div>

        <div class="rise rise-2">
            <div class="frame rounded-[2rem] bg-[#F8F3E6]">
                <img src="/images/hero.jpg" alt="Ilustração de uma mãe e seu filho brincando de encaixar formas em um tapete" class="aspect-square w-full object-cover" width="1024" height="1024" fetchpriority="high">
            </div>
        </div>
    </section>

    <!-- Recursos -->
    <section id="recursos" class="bg-white">
        <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
            <h2 class="reveal display max-w-2xl text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                Três coisas que o app faz por você
            </h2>

            <!-- Agenda -->
            <div class="mt-14 grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
                <div class="reveal frame rounded-[2rem] bg-[#EEF4FA]">
                    <img src="/images/agenda.jpg" alt="Ilustração de uma mãe organizando a agenda de terapias do filho no calendário e no tablet" class="aspect-[4/3] w-full object-cover" loading="lazy" width="1200" height="896">
                </div>
                <div class="reveal">
                    <p class="display text-sm font-semibold text-[var(--blue)]">Agenda e lembretes</p>
                    <h3 class="display mt-2 text-3xl font-bold leading-tight">Organize sua rotina</h3>
                    <p class="mt-4 max-w-md text-lg leading-relaxed text-[var(--ink-2)]">
                        Cadastre os dias e horários das terapias do seu filho e receba lembretes tranquilos antes de cada compromisso.
                    </p>
                </div>
            </div>

            <!-- Saúde -->
            <div class="mt-20 grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
                <div class="reveal order-2 lg:order-1">
                    <p class="display text-sm font-semibold text-[var(--teal)]">Saúde e evolução</p>
                    <h3 class="display mt-2 text-3xl font-bold leading-tight">Acompanhe a evolução do seu filho</h3>
                    <p class="mt-4 max-w-md text-lg leading-relaxed text-[var(--ink-2)]">
                        Guarde resultados de exames, remédios e informações importantes sempre à mão. Registre peso e altura, marque as doses do dia e anote tudo no diário.
                    </p>
                </div>
                <div class="reveal frame order-1 rounded-[2rem] bg-[#EEF4FA] lg:order-2">
                    <img src="/images/saude.jpg" alt="Ilustração de uma mãe medindo a altura do filho em uma régua de parede" class="aspect-[4/3] w-full object-cover" loading="lazy" width="1200" height="896">
                </div>
            </div>

            <!-- Notícias -->
            <div class="mt-20 grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
                <div class="reveal frame rounded-[2rem] bg-[#FBF1E4]">
                    <img src="/images/noticias.jpg" alt="Ilustração de uma mãe brincando com dois filhos e blocos de madeira" class="aspect-[4/3] w-full object-cover" loading="lazy" width="1200" height="896">
                </div>
                <div class="reveal">
                    <p class="display text-sm font-semibold text-[var(--amber)]">Notícias sobre TEA</p>
                    <h3 class="display mt-2 text-3xl font-bold leading-tight">Saiba mais sobre tratamentos e avanços</h3>
                    <p class="mt-4 max-w-md text-lg leading-relaxed text-[var(--ink-2)]">
                        Leia conteúdos confiáveis sobre autismo, descubra orientações práticas para o dia a dia e salve os artigos que quiser reler.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Conta -->
    <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
            <div class="reveal">
                <h2 class="display text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Sua conta, do seu jeito</h2>
                <p class="mt-4 max-w-md text-lg leading-relaxed text-[var(--ink-2)]">
                    Entre com e-mail e senha, com Google ou com Apple. Cadastre um perfil para cada criança e esqueceu a senha? É só pedir um link no seu e-mail.
                </p>
            </div>
            <div class="reveal frame rounded-[2rem] bg-[#DCEAF2]">
                <img src="/images/conta.jpg" alt="Ilustração de uma mulher recebendo um e-mail de recuperação de senha no celular" class="aspect-[16/9] w-full object-cover" loading="lazy" width="1376" height="768">
            </div>
        </div>
    </section>

    <!-- Baixar -->
    <section id="baixar" class="bg-[var(--blue)] text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:gap-16 lg:py-24">
            <div class="reveal">
                <h2 class="display text-3xl font-bold leading-tight tracking-tight sm:text-5xl">Em breve nas lojas</h2>
                <p class="mt-4 max-w-md text-lg leading-relaxed text-white/85">
                    Estamos terminando os últimos ajustes. O Meu Mundo TEA será gratuito para baixar no Android e no iPhone, e os botões abaixo vão funcionar assim que o app for publicado.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-2xl bg-white px-5 text-[var(--blue)]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                        <span class="leading-tight"><span class="block text-[11px] opacity-70">Em breve na</span><span class="display block text-base font-semibold">Google Play</span></span>
                    </span>
                    <span aria-disabled="true" class="store inline-flex min-h-[56px] cursor-not-allowed items-center gap-3 rounded-2xl border-2 border-white px-5">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/></svg>
                        <span class="leading-tight"><span class="block text-[11px] opacity-80">Em breve na</span><span class="display block text-base font-semibold">App Store</span></span>
                    </span>
                </div>
            </div>
            <div class="reveal">
                <div class="frame mx-auto max-w-md rounded-[2rem] bg-white">
                    <img src="/images/terapia.jpg" alt="Ilustração de uma terapeuta mostrando cartões coloridos para uma criança em uma mesinha" class="bob aspect-square w-full object-cover" loading="lazy" width="1024" height="1024">
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-[var(--ink)] text-white/70">
    <div class="mx-auto flex max-w-6xl flex-col justify-between gap-3 px-5 py-8 text-sm sm:flex-row sm:px-8">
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
