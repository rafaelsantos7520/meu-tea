<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meu Mundo TEA — A rotina, saúde e evolução do seu filho em um só lugar</title>
    <meta name="description" content="Aplicativo para famílias e cuidadores de crianças no espectro autista organizarem terapias, medicações, exames e conquistas diárias.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Outfit:wght@600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        :root {
            --tea-primary: #004D99;
            --tea-primary-container: #1565C0;
            --tea-secondary: #006A61;
            --tea-secondary-soft: #9FF2E5;
            --tea-bg: #F9F9FF;
            --tea-surface-low: #F2F3FB;
            --tea-surface-lowest: #FFFFFF;
            --tea-ink: #191C21;
            --tea-ink-muted: #424752;
            --tea-outline: #C2C6D4;
            --tea-blue: #0D5BB5;
            --tea-blue-soft: #E8F1FC;
            --tea-green: #0F7B4F;
            --tea-green-soft: #E4F5EC;
            --tea-yellow: #9A5B00;
            --tea-yellow-soft: #FEF4DC;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Lato', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--tea-bg);
            color: var(--tea-ink);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif;
        }

        .font-mono-label {
            font-family: 'Red Hat Mono', ui-monospace, monospace;
        }

        /* Animations */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }

        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }

        @keyframes progressFill {
            from { width: 0%; }
            to { width: 100%; }
        }

        .animate-float-slow {
            animation: floatSlow 7s ease-in-out infinite;
        }

        .animate-float-reverse {
            animation: floatReverse 6s ease-in-out infinite;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .phone-screen-img {
            transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .tour-progress-active {
            animation: progressFill 4.5s linear forwards;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .animate-float-slow, .animate-float-reverse, .tour-progress-active { animation: none !important; }
            .reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="antialiased selection:bg-[#004D99] selection:text-white">
    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-[#C2C6D4]/45 bg-[#F9F9FF]/85 backdrop-blur-lg">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#004D99] to-[#1565C0] text-white shadow-sm shadow-[#004D99]/25">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                </span>
                <div>
                    <span class="font-display block text-lg font-bold leading-tight text-[#191C21]">Meu Mundo TEA</span>
                    <span class="block text-xs text-[#424752]">Cuidado e rotina sem sobrecarga</span>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-bold text-[#424752] md:flex">
                <a href="#telas" class="transition hover:text-[#004D99]">O app por dentro</a>
                <a href="#funcionalidades" class="transition hover:text-[#004D99]">Funcionalidades</a>
                <a href="#proposito" class="transition hover:text-[#004D99]">Para quem é</a>
                <a href="#baixar" class="transition hover:text-[#004D99]">Baixar</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="/up" class="inline-flex items-center gap-2 rounded-full border border-[#0F7B4F]/20 bg-[#E4F5EC] px-3 py-1.5 text-xs font-bold text-[#0F7B4F] transition hover:bg-[#d3efe0]">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#0F7B4F] opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#0F7B4F]"></span>
                    </span>
                    API Online
                </a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section class="relative overflow-hidden pb-16 pt-10 sm:pb-20 sm:pt-14 lg:pb-24 lg:pt-20">
            <!-- Ambient background blobs -->
            <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-96 w-96 rounded-full bg-[#DAE5FF]/60 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-24 top-16 -z-10 h-96 w-96 rounded-full bg-[#9FF2E5]/35 blur-3xl"></div>

            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <!-- Left Copy -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#0D5BB5]/15 bg-[#E8F1FC] px-3.5 py-1.5 text-xs font-bold text-[#0D5BB5]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0D5BB5]"></span>
                        Apoio diário para famílias no espectro autista
                    </div>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-[#191C21] sm:text-5xl sm:leading-[1.1]">
                        A rotina, a saúde e a evolução do seu filho em um só lugar.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-[#424752] sm:text-lg">
                        O <strong class="text-[#191C21]">Meu Mundo TEA</strong> ajuda mães, pais e cuidadores a organizar
                        terapias, acompanhar medicações, guardar exames e registrar conquistas diárias — com calma,
                        clareza e tudo sempre à mão.
                    </p>

                    <!-- Interactive Tour Controls -->
                    <div class="mt-7 rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF]/80 p-3.5 shadow-sm backdrop-blur-sm">
                        <div class="flex items-center justify-between px-1 pb-2.5">
                            <span class="font-mono-label text-[11px] uppercase tracking-wider text-[#424752]">
                                Tour interativo do app
                            </span>
                            <span id="tour-step-label" class="text-xs font-bold text-[#004D99]">1 / 4 • Tela Inicial</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4" role="tablist" aria-label="Telas do aplicativo">
                            <button type="button" data-tour-index="0" class="tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#004D99] text-white shadow-sm">
                                Início
                            </button>
                            <button type="button" data-tour-index="1" class="tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#F2F3FB] text-[#424752] hover:bg-[#E8F1FC] hover:text-[#0D5BB5]">
                                Agenda
                            </button>
                            <button type="button" data-tour-index="2" class="tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#F2F3FB] text-[#424752] hover:bg-[#E8F1FC] hover:text-[#0D5BB5]">
                                Saúde
                            </button>
                            <button type="button" data-tour-index="3" class="tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#F2F3FB] text-[#424752] hover:bg-[#E8F1FC] hover:text-[#0D5BB5]">
                                Notícias TEA
                            </button>
                        </div>
                        <div class="mt-2.5 h-1 w-full overflow-hidden rounded-full bg-[#E1E2EA]">
                            <div id="tour-progress-bar" class="h-full rounded-full bg-[#004D99] tour-progress-active"></div>
                        </div>
                    </div>

                    <!-- Store Buttons (Em breve) -->
                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            title="Em breve na Google Play"
                            class="inline-flex min-h-[56px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#C2C6D4] bg-[#FFFFFF] px-5 py-3 text-left opacity-80 shadow-sm"
                        >
                            <svg class="h-7 w-7 shrink-0 text-[#424752]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/>
                            </svg>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-[#0D5BB5]">Em breve no</span>
                                <span class="font-display block text-base font-bold leading-tight text-[#191C21]">Google Play</span>
                            </div>
                        </button>

                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            title="Em breve na App Store"
                            class="inline-flex min-h-[56px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#C2C6D4] bg-[#FFFFFF] px-5 py-3 text-left opacity-80 shadow-sm"
                        >
                            <svg class="h-7 w-7 shrink-0 text-[#424752]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/>
                            </svg>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-[#006A61]">Em breve na</span>
                                <span class="font-display block text-base font-bold leading-tight text-[#191C21]">App Store</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Right: Real App Phone Showcase -->
                <div class="relative lg:col-span-5">
                    <!-- Floating pill top-left -->
                    <div class="animate-float-reverse absolute -left-2 top-8 z-20 hidden rounded-2xl border border-[#C2C6D4]/70 bg-[#FFFFFF]/95 px-3.5 py-2.5 shadow-lg shadow-[#004D99]/10 backdrop-blur-sm sm:flex sm:items-center sm:gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#E4F5EC] text-[#0F7B4F]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-xs font-bold text-[#191C21]">Telas reais do app</span>
                            <span class="block text-[11px] text-[#424752]">Android &amp; iOS</span>
                        </div>
                    </div>

                    <!-- Phone Frame -->
                    <div class="animate-float-slow mx-auto w-[285px] sm:w-[310px]">
                        <div class="relative rounded-[42px] border-[8px] border-[#191C21] bg-[#191C21] p-1.5 shadow-2xl shadow-[#004D99]/25">
                            <!-- Notch / Speaker -->
                            <div class="mx-auto mb-1.5 h-4 w-24 rounded-full bg-[#0f1115]"></div>

                            <div class="relative aspect-[9/19.2] w-full overflow-hidden rounded-[30px] bg-[#F9F9FF]">
                                <img
                                    id="hero-phone-img"
                                    src="/images/app/inicio_1.jpg"
                                    alt="Tela inicial do aplicativo Meu Mundo TEA"
                                    class="phone-screen-img h-full w-full object-cover object-top"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Floating caption bottom-right -->
                    <div class="mx-auto mt-4 max-w-xs rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF]/95 px-4 py-3 text-center shadow-md shadow-[#004D99]/5 lg:absolute lg:-bottom-2 lg:-right-2 lg:z-20 lg:mt-0 lg:text-left">
                        <p id="tour-caption-title" class="font-display text-sm font-bold text-[#004D99]">Painel Diário (Início)</p>
                        <p id="tour-caption-desc" class="mt-0.5 text-xs text-[#424752]">Visão rápida das próximas terapias, doses do dia e atalhos essenciais.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Editorial Story + Nano Banana Illustration -->
        <section id="proposito" class="border-y border-[#C2C6D4]/45 bg-[#FFFFFF] py-16 sm:py-20">
            <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="reveal lg:col-span-6">
                    <div class="overflow-hidden rounded-3xl border border-[#C2C6D4]/60 bg-[#F9F9FF] shadow-lg shadow-[#004D99]/10">
                        <img
                            src="/images/hero-acolher.jpg"
                            alt="Mãe e filho em um ambiente calmo e acolhedor montando blocos juntos"
                            class="h-auto w-full object-cover"
                            loading="lazy"
                        />
                    </div>
                </div>

                <div class="reveal lg:col-span-6">
                    <span class="inline-flex rounded-full bg-[#9FF2E5]/60 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#006A61]">
                        Por que criamos o Meu Mundo TEA
                    </span>
                    <h2 class="mt-3 text-2xl font-bold text-[#191C21] sm:text-3xl">
                        Menos sobrecarga mental, mais presença com quem você ama
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-[#424752]">
                        Quem cuida de uma criança no espectro autista lida diariamente com fonoaudiologia, terapia
                        ocupacional, psicologia, receitas médicas, alergias e horários de medicação — quase sempre
                        espalhados em papéis e conversas de WhatsApp.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-[#424752]">
                        O <strong class="text-[#191C21]">Meu Mundo TEA</strong> reúne tudo em um só espaço seguro,
                        com cores suaves e organização pensada para aliviar a rotina da família.
                    </p>

                    <div class="mt-6 grid grid-cols-2 gap-3.5">
                        <div class="rounded-2xl bg-[#F2F3FB] p-4">
                            <p class="font-display text-base font-bold text-[#004D99]">Perfil completo</p>
                            <p class="mt-1 text-xs text-[#424752]">Nível de suporte, alergias e dados rápidos para consultas.</p>
                        </div>
                        <div class="rounded-2xl bg-[#F2F3FB] p-4">
                            <p class="font-display text-base font-bold text-[#006A61]">Diário e marcos</p>
                            <p class="mt-1 text-xs text-[#424752]">Registre conquistas, sono e observações para os terapeutas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Real Screens Gallery -->
        <section id="telas" class="bg-[#F2F3FB] py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div class="max-w-2xl">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#004D99]">O app na prática</span>
                        <h2 class="mt-2 text-2xl font-bold text-[#191C21] sm:text-3xl">
                            Conheça as telas reais do Meu Mundo TEA
                        </h2>
                        <p class="mt-2 text-base text-[#424752]">
                            Cada tela foi desenhada para ser clara, acolhedora e rápida de usar no dia a dia.
                        </p>
                    </div>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <figure class="reveal group rounded-3xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="overflow-hidden rounded-2xl border border-[#E1E2EA] bg-[#F9F9FF]">
                            <img src="/images/app/inicio_1.jpg" alt="Tela inicial do app Meu Mundo TEA" class="aspect-[9/17] w-full object-cover object-top transition duration-500 group-hover:scale-[1.02]" loading="lazy" />
                        </div>
                        <figcaption class="mt-3.5">
                            <span class="inline-block rounded-full bg-[#E8F1FC] px-2.5 py-0.5 text-[11px] font-bold text-[#0D5BB5]">Início</span>
                            <p class="mt-1.5 font-display text-base font-bold text-[#191C21]">Resumo do dia</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#424752]">Próximos compromissos, medicações e visão geral da criança.</p>
                        </figcaption>
                    </figure>

                    <figure class="reveal group rounded-3xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="overflow-hidden rounded-2xl border border-[#E1E2EA] bg-[#F9F9FF]">
                            <img src="/images/app/agenda_1.jpg" alt="Tela de agenda de terapias e lembretes" class="aspect-[9/17] w-full object-cover object-top transition duration-500 group-hover:scale-[1.02]" loading="lazy" />
                        </div>
                        <figcaption class="mt-3.5">
                            <span class="inline-block rounded-full bg-[#E8F1FC] px-2.5 py-0.5 text-[11px] font-bold text-[#0D5BB5]">Agenda</span>
                            <p class="mt-1.5 font-display text-base font-bold text-[#191C21]">Terapias e consultas</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#424752]">Calendário claro com lembretes tranquilos para cada sessão.</p>
                        </figcaption>
                    </figure>

                    <figure class="reveal group rounded-3xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="overflow-hidden rounded-2xl border border-[#E1E2EA] bg-[#F9F9FF]">
                            <img src="/images/app/onboarding_2.jpg" alt="Módulo de saúde, exames e evolução" class="aspect-[9/17] w-full object-cover object-top transition duration-500 group-hover:scale-[1.02]" loading="lazy" />
                        </div>
                        <figcaption class="mt-3.5">
                            <span class="inline-block rounded-full bg-[#E4F5EC] px-2.5 py-0.5 text-[11px] font-bold text-[#0F7B4F]">Saúde</span>
                            <p class="mt-1.5 font-display text-base font-bold text-[#191C21]">Medicações e exames</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#424752]">Controle de doses diárias, receitas, crescimento e diário.</p>
                        </figcaption>
                    </figure>

                    <figure class="reveal group rounded-3xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="overflow-hidden rounded-2xl border border-[#E1E2EA] bg-[#F9F9FF]">
                            <img src="/images/app/onboarding_3.jpg" alt="Módulo de notícias e conteúdos confiáveis sobre TEA" class="aspect-[9/17] w-full object-cover object-top transition duration-500 group-hover:scale-[1.02]" loading="lazy" />
                        </div>
                        <figcaption class="mt-3.5">
                            <span class="inline-block rounded-full bg-[#FEF4DC] px-2.5 py-0.5 text-[11px] font-bold text-[#9A5B00]">Conteúdos</span>
                            <p class="mt-1.5 font-display text-base font-bold text-[#191C21]">Notícias sobre TEA</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#424752]">Artigos confiáveis sobre tratamentos, direitos e rotina.</p>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- Funcionalidades -->
        <section id="funcionalidades" class="py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="reveal max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#006A61]">Recursos principais</span>
                    <h2 class="mt-2 text-2xl font-bold text-[#191C21] sm:text-3xl">
                        Tudo o que a família precisa no bolso
                    </h2>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    <article class="reveal rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#E8F1FC] px-3 py-1 text-xs font-bold text-[#0D5BB5]">Rotina</span>
                        <h3 class="mt-4 text-lg font-bold text-[#191C21]">Agenda de terapias</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Organize fonoaudiologia, TO, psicopedagogia e consultas médicas com notificações no horário certo.
                        </p>
                    </article>

                    <article class="reveal rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#E4F5EC] px-3 py-1 text-xs font-bold text-[#0F7B4F]">Cuidados</span>
                        <h3 class="mt-4 text-lg font-bold text-[#191C21]">Doses e histórico médico</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Marque doses tomadas no dia, registre peso/altura e mantenha alergias e laudos organizados.
                        </p>
                    </article>

                    <article class="reveal rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#FEF4DC] px-3 py-1 text-xs font-bold text-[#9A5B00]">Informação</span>
                        <h3 class="mt-4 text-lg font-bold text-[#191C21]">Guias e notícias sobre TEA</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Salve matérias importantes para ler com calma e descubra orientações práticas para o dia a dia.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Baixar CTA -->
        <section id="baixar" class="border-t border-[#C2C6D4]/40 bg-gradient-to-br from-[#004D99] to-[#1565C0] py-14 text-white sm:py-16">
            <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
                <div class="max-w-xl">
                    <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#9FF2E5]">
                        Lançamento em breve
                    </span>
                    <h2 class="mt-3 text-2xl font-bold sm:text-3xl">Em breve na Google Play e App Store</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#DAE5FF] sm:text-base">
                        Estamos finalizando os últimos ajustes do Meu Mundo TEA para liberar o download gratuito no Android e iOS.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        class="inline-flex min-h-[54px] cursor-not-allowed items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-5 py-2.5 text-left text-white/90"
                    >
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/>
                        </svg>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#9FF2E5]">Em breve</span>
                            <span class="font-display block text-sm font-bold">Google Play</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        class="inline-flex min-h-[54px] cursor-not-allowed items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-5 py-2.5 text-left text-white/90"
                    >
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/>
                        </svg>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#9FF2E5]">Em breve</span>
                            <span class="font-display block text-sm font-bold">App Store</span>
                        </div>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#C2C6D4]/50 bg-[#F9F9FF] py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 text-xs text-[#424752] sm:flex-row sm:px-6 lg:px-8">
            <p><strong class="text-[#191C21]">Meu Mundo TEA</strong> • Plataforma de apoio às famílias</p>
            <div class="flex items-center gap-4">
                <a href="/up" class="font-bold text-[#0F7B4F] hover:underline">Status da API</a>
                <a href="/docs/api" class="font-bold text-[#004D99] hover:underline">Documentação da API</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // Scroll reveal
            const revealEls = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach((el) => observer.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }

            // Interactive App Tour
            const slides = [
                {
                    src: '/images/app/inicio_1.jpg',
                    alt: 'Tela inicial do aplicativo Meu Mundo TEA',
                    step: '1 / 4 • Tela Inicial',
                    title: 'Painel Diário (Início)',
                    desc: 'Visão rápida das próximas terapias, doses do dia e atalhos essenciais.'
                },
                {
                    src: '/images/app/agenda_1.jpg',
                    alt: 'Tela de agenda de terapias do Meu Mundo TEA',
                    step: '2 / 4 • Agenda',
                    title: 'Agenda e Lembretes',
                    desc: 'Organize terapias e consultas com lembretes tranquilos antes de cada horário.'
                },
                {
                    src: '/images/app/onboarding_2.jpg',
                    alt: 'Tela de saúde e evolução do Meu Mundo TEA',
                    step: '3 / 4 • Saúde',
                    title: 'Saúde e Evolução',
                    desc: 'Acompanhe medicações, exames, crescimento e registros no diário.'
                },
                {
                    src: '/images/app/onboarding_3.jpg',
                    alt: 'Tela de notícias e dicas sobre TEA',
                    step: '4 / 4 • Notícias TEA',
                    title: 'Conteúdos Confiáveis',
                    desc: 'Artigos práticos sobre tratamentos, direitos e rotina no espectro autista.'
                }
            ];

            const imgEl = document.getElementById('hero-phone-img');
            const stepEl = document.getElementById('tour-step-label');
            const titleEl = document.getElementById('tour-caption-title');
            const descEl = document.getElementById('tour-caption-desc');
            const progressEl = document.getElementById('tour-progress-bar');
            const tabs = document.querySelectorAll('.tour-tab');

            let current = 0;
            let timer = null;

            function setSlide(index) {
                current = index;
                const item = slides[index];

                imgEl.style.opacity = '0.25';
                imgEl.style.transform = 'scale(0.985)';
                setTimeout(() => {
                    imgEl.src = item.src;
                    imgEl.alt = item.alt;
                    imgEl.style.opacity = '1';
                    imgEl.style.transform = 'scale(1)';
                }, 160);

                stepEl.textContent = item.step;
                titleEl.textContent = item.title;
                descEl.textContent = item.desc;

                tabs.forEach((tab, idx) => {
                    if (idx === index) {
                        tab.className = 'tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#004D99] text-white shadow-sm';
                    } else {
                        tab.className = 'tour-tab rounded-xl px-3 py-2 text-left text-xs font-bold transition bg-[#F2F3FB] text-[#424752] hover:bg-[#E8F1FC] hover:text-[#0D5BB5]';
                    }
                });

                progressEl.classList.remove('tour-progress-active');
                void progressEl.offsetWidth;
                progressEl.classList.add('tour-progress-active');
            }

            function startAutoTour() {
                clearInterval(timer);
                timer = setInterval(() => {
                    setSlide((current + 1) % slides.length);
                }, 4500);
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const idx = Number(tab.getAttribute('data-tour-index'));
                    setSlide(idx);
                    startAutoTour();
                });
            });

            startAutoTour();
        })();
    </script>
</body>
</html>
