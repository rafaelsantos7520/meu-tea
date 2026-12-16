<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meu Mundo TEA — Cuidado, rotina e acolhimento em um só lugar</title>
    <meta name="description" content="Aplicativo criado para mães, pais e cuidadores de crianças no espectro autista organizarem terapias, medicações, exames e conquistas diárias com leveza.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        :root {
            --bg-ivory: #FAF8F4;
            --bg-cream: #F3EFE7;
            --bg-night: #0B1D33;
            --ink-main: #141923;
            --ink-soft: #4B5565;
            --ocean: #0B4F9C;
            --ocean-soft: #DCEAFF;
            --sage: #0C6E63;
            --sage-soft: #D7F2EB;
            --amber: #A65A17;
            --amber-soft: #FBEBD7;
            --line: rgba(20, 25, 35, 0.10);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--bg-ivory);
            color: var(--ink-main);
            overflow-x: hidden;
        }

        .font-serif-editorial {
            font-family: 'Instrument Serif', Georgia, serif;
        }

        .font-mono-meta {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }

        /* Subtle grain overlay for tactile editorial feel */
        .bg-editorial-mesh {
            background-image:
                radial-gradient(at 12% 8%, rgba(220, 234, 255, 0.72) 0px, transparent 48%),
                radial-gradient(at 88% 12%, rgba(215, 242, 235, 0.65) 0px, transparent 45%),
                radial-gradient(at 52% 90%, rgba(251, 235, 215, 0.5) 0px, transparent 50%);
        }

        /* Entrance & ambient motion */
        @keyframes heroRise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatGentle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }

        .hero-stagger-1 { animation: heroRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .hero-stagger-2 { animation: heroRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both; }
        .hero-stagger-3 { animation: heroRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both; }
        .hero-stagger-4 { animation: heroRise 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both; }

        .float-gentle {
            animation: floatGentle 6.5s ease-in-out infinite;
        }

        .reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .store-btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .bento-card {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }

        .bento-card:hover {
            transform: translateY(-3px);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .hero-stagger-1, .hero-stagger-2, .hero-stagger-3, .hero-stagger-4, .float-gentle {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
            .reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="antialiased selection:bg-[#0B4F9C] selection:text-white">
    <!-- Minimal Editorial Header -->
    <header class="sticky top-0 z-40 border-b border-[#141923]/[0.07] bg-[#FAF8F4]/85 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0B4F9C] text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 21c-4.5-3.2-8-6.5-8-10.5A4.5 4.5 0 0 1 12 7.2a4.5 4.5 0 0 1 8 3.3c0 4-3.5 7.3-8 10.5Z"/>
                    </svg>
                </span>
                <span class="text-base font-extrabold tracking-tight text-[#141923]">Meu Mundo TEA</span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-[#4B5565] md:flex">
                <a href="#rotina" class="transition hover:text-[#141923]">Como funciona</a>
                <a href="#proposito" class="transition hover:text-[#141923]">Nossa missão</a>
                <a href="#baixar" class="transition hover:text-[#141923]">Lançamento</a>
            </nav>

            <a href="/up" class="inline-flex items-center gap-2 rounded-full border border-[#0C6E63]/20 bg-[#D7F2EB]/70 px-3.5 py-1.5 text-xs font-semibold text-[#0C6E63] transition hover:bg-[#D7F2EB]">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#0C6E63] opacity-70"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-[#0C6E63]"></span>
                </span>
                API ativa
            </a>
        </div>
    </header>

    <main>
        <!-- HERO: Full Editorial + Live Interactive Day-in-the-Life Canvas -->
        <section class="bg-editorial-mesh relative pb-20 pt-12 sm:pb-28 sm:pt-16 lg:pb-32 lg:pt-20">
            <div class="mx-auto grid max-w-6xl items-center gap-14 px-5 sm:px-8 lg:grid-cols-12">
                <!-- Left Editorial Column -->
                <div class="lg:col-span-6">
                    <div class="hero-stagger-1 inline-flex items-center gap-2.5 rounded-full border border-[#141923]/10 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-[#4B5565] shadow-xs backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0B4F9C]"></span>
                        Feito para famílias no espectro autista
                    </div>

                    <h1 class="hero-stagger-2 mt-6 text-4xl font-extrabold leading-[1.06] tracking-tight text-[#141923] sm:text-5xl lg:text-[3.5rem]">
                        Cuidar de quem você ama
                        <span class="font-serif-editorial block font-normal italic text-[#0B4F9C] sm:text-[3.75rem] lg:text-[4.15rem]">
                            sem carregar tudo sozinho.
                        </span>
                    </h1>

                    <p class="hero-stagger-3 mt-6 max-w-xl text-base leading-relaxed text-[#4B5565] sm:text-lg">
                        O <strong class="font-semibold text-[#141923]">Meu Mundo TEA</strong> reúne terapias, horários de
                        medicação, exames e pequenas conquistas diárias em um espaço calmo, desenhado para aliviar a
                        sobrecarga de mães, pais e cuidadores.
                    </p>

                    <!-- Store Badges (Coming Soon — Non-functional) -->
                    <div class="hero-stagger-3 mt-9 flex flex-wrap items-center gap-3.5">
                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            title="Em breve na Google Play"
                            class="store-btn group inline-flex min-h-[58px] cursor-not-allowed items-center gap-3.5 rounded-2xl bg-[#141923] px-5 py-3 text-left text-white/95 opacity-85 shadow-lg shadow-[#141923]/10"
                        >
                            <svg class="h-6 w-6 shrink-0 text-[#D7F2EB]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/>
                            </svg>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-widest text-white/60">Em breve no</span>
                                <span class="block text-[15px] font-bold leading-tight">Google Play</span>
                            </div>
                        </button>

                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            title="Em breve na App Store"
                            class="store-btn group inline-flex min-h-[58px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#141923]/15 bg-white px-5 py-3 text-left text-[#141923] opacity-85 shadow-sm"
                        >
                            <svg class="h-6 w-6 shrink-0 text-[#141923]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/>
                            </svg>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-widest text-[#4B5565]">Em breve na</span>
                                <span class="block text-[15px] font-bold leading-tight">App Store</span>
                            </div>
                        </button>
                    </div>

                    <p class="hero-stagger-3 mt-4 text-xs text-[#4B5565]">
                        Download gratuito em preparação para Android e iOS. Experimente a prévia interativa ao lado.
                    </p>
                </div>

                <!-- Right Column: Live Interactive Care Workspace (No Screenshots!) -->
                <div class="hero-stagger-4 relative lg:col-span-6">
                    <div class="relative mx-auto max-w-lg rounded-[32px] border border-[#141923]/[0.08] bg-white/90 p-5 shadow-2xl shadow-[#0B4F9C]/[0.08] backdrop-blur-md sm:p-6">
                        <!-- Top bar inside interactive preview -->
                        <div class="flex items-center justify-between border-b border-[#141923]/[0.06] pb-4">
                            <div>
                                <p class="font-mono-meta text-[11px] uppercase tracking-wider text-[#4B5565]">Rotina de hoje</p>
                                <h2 class="mt-0.5 text-lg font-bold text-[#141923]">Acompanhamento do Leo</h2>
                            </div>
                            <span class="rounded-full bg-[#DCEAFF] px-3 py-1 text-xs font-bold text-[#0B4F9C]">
                                Nível 1 • 6 anos
                            </span>
                        </div>

                        <!-- Interactive Medication Doses -->
                        <div class="mt-5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#0C6E63]">Medicações do dia</span>
                                <span id="dose-counter" class="font-mono-meta text-xs font-semibold text-[#0C6E63]">1 de 2 tomadas</span>
                            </div>

                            <div class="mt-2.5 space-y-2.5">
                                <button
                                    type="button"
                                    data-dose-btn
                                    data-checked="true"
                                    class="dose-item flex w-full items-center justify-between rounded-2xl border border-[#0C6E63]/25 bg-[#D7F2EB]/45 px-4 py-3 text-left transition hover:bg-[#D7F2EB]/70"
                                >
                                    <div class="flex items-center gap-3">
                                        <span class="dose-check flex h-6 w-6 items-center justify-center rounded-full bg-[#0C6E63] text-white transition">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-[#141923]">Vitamina D3 • 5 gotas</p>
                                            <p class="text-xs text-[#4B5565]">08:00 • Após o café da manhã</p>
                                        </div>
                                    </div>
                                    <span class="dose-badge rounded-full bg-[#0C6E63]/15 px-2.5 py-0.5 text-[11px] font-bold text-[#0C6E63]">Tomada</span>
                                </button>

                                <button
                                    type="button"
                                    data-dose-btn
                                    data-checked="false"
                                    class="dose-item flex w-full items-center justify-between rounded-2xl border border-[#141923]/10 bg-[#FAF8F4] px-4 py-3 text-left transition hover:border-[#0B4F9C]/35 hover:bg-[#DCEAFF]/30"
                                >
                                    <div class="flex items-center gap-3">
                                        <span class="dose-check flex h-6 w-6 items-center justify-center rounded-full border-2 border-[#141923]/25 bg-white text-transparent transition">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-[#141923]">Risperidona • 0,5 ml</p>
                                            <p class="text-xs text-[#4B5565]">20:00 • Toque para marcar</p>
                                        </div>
                                    </div>
                                    <span class="dose-badge rounded-full bg-[#FBEBD7] px-2.5 py-0.5 text-[11px] font-bold text-[#A65A17]">Pendente</span>
                                </button>
                            </div>
                        </div>

                        <!-- Upcoming Therapy Card -->
                        <div class="mt-5 rounded-2xl border border-[#0B4F9C]/15 bg-[#DCEAFF]/35 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#0B4F9C]">Próxima terapia</span>
                                <span class="font-mono-meta text-xs font-semibold text-[#0B4F9C]">14:30</span>
                            </div>
                            <p class="mt-1.5 text-base font-bold text-[#141923]">Terapia Ocupacional — Integração Sensorial</p>
                            <p class="mt-0.5 text-xs text-[#4B5565]">Dra. Camila Rocha • Lembrete silencioso 30 min antes</p>
                        </div>

                        <!-- Interactive Mood Check-in -->
                        <div class="mt-5 border-t border-[#141923]/[0.06] pt-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#4B5565]">Como está o dia no diário?</span>
                                <span id="mood-feedback" class="text-xs font-semibold text-[#0B4F9C]">Registrado: Tranquilo</span>
                            </div>
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                <button type="button" data-mood="Tranquilo" class="mood-chip rounded-full bg-[#0B4F9C] px-3.5 py-1.5 text-xs font-semibold text-white transition">Tranquilo</button>
                                <button type="button" data-mood="Focado" class="mood-chip rounded-full bg-[#F3EFE7] px-3.5 py-1.5 text-xs font-semibold text-[#4B5565] transition hover:bg-[#DCEAFF] hover:text-[#0B4F9C]">Focado</button>
                                <button type="button" data-mood="Sensível" class="mood-chip rounded-full bg-[#F3EFE7] px-3.5 py-1.5 text-xs font-semibold text-[#4B5565] transition hover:bg-[#FBEBD7] hover:text-[#A65A17]">Sensível</button>
                                <button type="button" data-mood="Descansando" class="mood-chip rounded-full bg-[#F3EFE7] px-3.5 py-1.5 text-xs font-semibold text-[#4B5565] transition hover:bg-[#D7F2EB] hover:text-[#0C6E63]">Descansando</button>
                            </div>
                        </div>
                    </div>

                    <!-- Subtle floating accent pill -->
                    <div class="float-gentle pointer-events-none absolute -bottom-5 -left-3 hidden rounded-2xl border border-[#141923]/10 bg-white px-4 py-2.5 shadow-lg shadow-[#141923]/5 sm:block">
                        <p class="text-xs font-bold text-[#141923]">Toque nos itens acima</p>
                        <p class="text-[11px] text-[#4B5565]">Simulação viva da rotina no app</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- DARK CONTRAST EDITORIAL BAND: O porquê -->
        <section id="proposito" class="relative overflow-hidden bg-[#0B1D33] py-20 text-[#FAF8F4] sm:py-28">
            <div class="pointer-events-none absolute right-0 top-0 h-96 w-96 rounded-full bg-[#0B4F9C]/35 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 left-0 h-80 w-80 rounded-full bg-[#0C6E63]/25 blur-3xl"></div>

            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="reveal max-w-3xl">
                    <span class="font-mono-meta text-xs uppercase tracking-widest text-[#9FF2E5]">Nossa missão</span>
                    <h2 class="mt-4 text-3xl font-bold leading-tight sm:text-5xl">
                        Entre terapias, receitas, alergias e horários, a mente de quem cuida
                        <span class="font-serif-editorial font-normal italic text-[#9FF2E5]">nunca descansa.</span>
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-[#CBD7E6] sm:text-lg">
                        Criamos o Meu Mundo TEA para tirar informações vitais de papéis soltos e grupos de mensagens —
                        entregando previsibilidade, memória compartilhada e paz no dia a dia.
                    </p>
                </div>

                <div class="mt-14 grid gap-8 border-t border-white/15 pt-10 md:grid-cols-3">
                    <div class="reveal">
                        <span class="font-mono-meta text-xs text-[#9FF2E5]">01</span>
                        <h3 class="mt-3 text-xl font-bold text-white">Previsibilidade gentil</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#CBD7E6]">
                            Lembretes calmos antes de cada terapia ou dose de medicação, sem alertas barulhentos ou telas confusas.
                        </p>
                    </div>
                    <div class="reveal">
                        <span class="font-mono-meta text-xs text-[#9FF2E5]">02</span>
                        <h3 class="mt-3 text-xl font-bold text-white">Histórico sempre pronto</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#CBD7E6]">
                            Chegue em qualquer consulta com laudos, alergias, peso, altura e observações do diário organizados em segundos.
                        </p>
                    </div>
                    <div class="reveal">
                        <span class="font-mono-meta text-xs text-[#9FF2E5]">03</span>
                        <h3 class="mt-3 text-xl font-bold text-white">Informação confiável</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#CBD7E6]">
                            Artigos selecionados sobre terapias, direitos e rotina no espectro autista, sem ruído nem desinformação.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ASYMMETRIC BENTO GRID: Interactive Modules -->
        <section id="rotina" class="py-20 sm:py-28">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="reveal max-w-2xl">
                    <span class="font-mono-meta text-xs uppercase tracking-widest text-[#0B4F9C]">Como o app funciona</span>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#141923] sm:text-4xl">
                        Quatro pilares desenhados para a vida real
                    </h2>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-12">
                    <!-- Bento 1 (7 cols): Interactive Weekly Therapy Schedule -->
                    <article class="bento-card reveal flex flex-col justify-between rounded-[28px] border border-[#141923]/[0.08] bg-white p-6 shadow-sm sm:p-8 lg:col-span-7">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span class="rounded-full bg-[#DCEAFF] px-3 py-1 text-xs font-bold text-[#0B4F9C]">Agenda de terapias</span>
                                <div class="flex gap-1.5" role="tablist" aria-label="Dias da semana">
                                    <button type="button" data-day="seg" class="day-btn rounded-lg bg-[#0B4F9C] px-2.5 py-1 text-xs font-bold text-white transition">Seg</button>
                                    <button type="button" data-day="ter" class="day-btn rounded-lg bg-[#F3EFE7] px-2.5 py-1 text-xs font-bold text-[#4B5565] transition hover:bg-[#DCEAFF]">Ter</button>
                                    <button type="button" data-day="qua" class="day-btn rounded-lg bg-[#F3EFE7] px-2.5 py-1 text-xs font-bold text-[#4B5565] transition hover:bg-[#DCEAFF]">Qua</button>
                                    <button type="button" data-day="qui" class="day-btn rounded-lg bg-[#F3EFE7] px-2.5 py-1 text-xs font-bold text-[#4B5565] transition hover:bg-[#DCEAFF]">Qui</button>
                                    <button type="button" data-day="sex" class="day-btn rounded-lg bg-[#F3EFE7] px-2.5 py-1 text-xs font-bold text-[#4B5565] transition hover:bg-[#DCEAFF]">Sex</button>
                                </div>
                            </div>

                            <h3 class="mt-5 text-2xl font-bold text-[#141923]">A semana inteira sob controle</h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#4B5565]">
                                Cadastre fonoaudiologia, TO, psicologia e consultas médicas. Clique nos dias acima para ver como a agenda se adapta.
                            </p>
                        </div>

                        <div id="agenda-list" class="mt-6 space-y-2.5">
                            <!-- Filled dynamically by script -->
                        </div>
                    </article>

                    <!-- Bento 2 (5 cols): Child Profile & Allergies -->
                    <article class="bento-card reveal flex flex-col justify-between rounded-[28px] border border-[#0C6E63]/15 bg-[#D7F2EB]/45 p-6 sm:p-8 lg:col-span-5">
                        <div>
                            <span class="rounded-full bg-white/85 px-3 py-1 text-xs font-bold text-[#0C6E63]">Perfil da criança</span>
                            <h3 class="mt-5 text-2xl font-bold text-[#141923]">Tudo pronto para qualquer consulta</h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#4B5565]">
                                Nível de suporte, alergias, medicações em uso e histórico de crescimento em um único cartão seguro.
                            </p>
                        </div>

                        <div class="mt-6 rounded-2xl border border-[#0C6E63]/15 bg-white p-4 shadow-xs">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-bold text-[#141923]">Ficha rápida</p>
                                <span class="font-mono-meta text-[11px] text-[#0C6E63]">Atualizado</span>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-[#DCEAFF] px-3 py-1 text-xs font-semibold text-[#0B4F9C]">Suporte Nível 1</span>
                                <span class="rounded-full bg-[#FBEBD7] px-3 py-1 text-xs font-semibold text-[#A65A17]">Alergia: Corante</span>
                                <span class="rounded-full bg-[#F3EFE7] px-3 py-1 text-xs font-semibold text-[#4B5565]">Sensível a ruídos</span>
                            </div>
                        </div>
                    </article>

                    <!-- Bento 3 (5 cols): Health, Growth & Diary -->
                    <article class="bento-card reveal flex flex-col justify-between rounded-[28px] border border-[#A65A17]/15 bg-[#FBEBD7]/50 p-6 sm:p-8 lg:col-span-5">
                        <div>
                            <span class="rounded-full bg-white/85 px-3 py-1 text-xs font-bold text-[#A65A17]">Saúde e diário</span>
                            <h3 class="mt-5 text-2xl font-bold text-[#141923]">Cada avanço registrado com carinho</h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#4B5565]">
                                Guarde laudos, receitas, medidas de peso e altura e anote conquistas, crises ou padrões de sono para levar aos terapeutas.
                            </p>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-white/90 p-3.5">
                                <p class="font-mono-meta text-[11px] text-[#4B5565]">Último marco</p>
                                <p class="mt-1 text-sm font-bold text-[#141923]">Dormiu a noite toda</p>
                            </div>
                            <div class="rounded-2xl bg-white/90 p-3.5">
                                <p class="font-mono-meta text-[11px] text-[#4B5565]">Exames salvos</p>
                                <p class="mt-1 text-sm font-bold text-[#141923]">Laudos e receitas</p>
                            </div>
                        </div>
                    </article>

                    <!-- Bento 4 (7 cols): Editorial Illustration + TEA Content -->
                    <article class="bento-card reveal grid overflow-hidden rounded-[28px] border border-[#141923]/[0.08] bg-white shadow-sm sm:grid-cols-12 lg:col-span-7">
                        <div class="flex flex-col justify-between p-6 sm:col-span-6 sm:p-8">
                            <div>
                                <span class="rounded-full bg-[#F3EFE7] px-3 py-1 text-xs font-bold text-[#141923]">Notícias e guias TEA</span>
                                <h3 class="mt-5 text-2xl font-bold text-[#141923]">Acolhimento baseado em ciência</h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#4B5565]">
                                    Leia matérias confiáveis sobre comunicação alternativa, direitos das famílias e estratégias práticas para o dia a dia.
                                </p>
                            </div>
                            <p class="mt-6 text-xs font-semibold text-[#0B4F9C]">Salve seus artigos favoritos para consultar quando precisar.</p>
                        </div>
                        <div class="relative min-h-[220px] bg-[#FAF8F4] sm:col-span-6">
                            <img
                                src="/images/hero-acolher.jpg"
                                alt="Mãe e filho brincando juntos em um ambiente tranquilo"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            />
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- CLOSING LAUNCH BAND -->
        <section id="baixar" class="border-t border-[#141923]/[0.08] bg-[#F3EFE7] py-20 sm:py-24">
            <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
                <span class="reveal font-mono-meta inline-block text-xs uppercase tracking-widest text-[#0B4F9C]">
                    Lançamento em breve
                </span>
                <h2 class="reveal mt-3 text-3xl font-extrabold tracking-tight text-[#141923] sm:text-5xl">
                    Um respiro na rotina da sua família,
                    <span class="font-serif-editorial font-normal italic text-[#0B4F9C]">direto no seu celular.</span>
                </h2>
                <p class="reveal mx-auto mt-4 max-w-xl text-base leading-relaxed text-[#4B5565]">
                    Estamos finalizando a publicação do Meu Mundo TEA nas lojas oficiais. Em breve você poderá baixar gratuitamente para Android e iOS.
                </p>

                <div class="reveal mt-9 flex flex-wrap items-center justify-center gap-4">
                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        class="inline-flex min-h-[58px] cursor-not-allowed items-center gap-3.5 rounded-2xl bg-[#141923] px-6 py-3 text-left text-white/95 opacity-85 shadow-lg shadow-[#141923]/10"
                    >
                        <svg class="h-6 w-6 shrink-0 text-[#D7F2EB]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M3.609 1.814L13.792 12 3.61 22.186a2.37 2.37 0 0 1-.497-1.464V3.278c0-.558.191-1.07.496-1.464zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 0 1 0 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/>
                        </svg>
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-widest text-white/60">Em breve no</span>
                            <span class="block text-[15px] font-bold leading-tight">Google Play</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        class="inline-flex min-h-[58px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#141923]/15 bg-white px-6 py-3 text-left text-[#141923] opacity-85 shadow-sm"
                    >
                        <svg class="h-6 w-6 shrink-0 text-[#141923]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.96 6.33c.67-.81 1.12-1.94 1-3.08-.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.86-1 2.97 1.07.08 2.15-.53 2.82-1.34z"/>
                        </svg>
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-widest text-[#4B5565]">Em breve na</span>
                            <span class="block text-[15px] font-bold leading-tight">App Store</span>
                        </div>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Minimal Footer -->
    <footer class="border-t border-[#141923]/[0.08] bg-[#FAF8F4] py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 text-xs text-[#4B5565] sm:flex-row sm:px-8">
            <p><strong class="font-bold text-[#141923]">Meu Mundo TEA</strong> • Feito com cuidado para famílias no espectro autista</p>
            <div class="flex items-center gap-5">
                <a href="/up" class="font-semibold text-[#0C6E63] hover:underline">Status da API</a>
                <a href="/docs/api" class="font-semibold text-[#0B4F9C] hover:underline">Documentação da API</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // 1. Scroll Reveal
            const reveals = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                reveals.forEach((el) => io.observe(el));
            } else {
                reveals.forEach((el) => el.classList.add('is-visible'));
            }

            // 2. Interactive Medication Doses in Hero
            const doseButtons = document.querySelectorAll('[data-dose-btn]');
            const doseCounter = document.getElementById('dose-counter');

            function updateDoseCounter() {
                let checked = 0;
                doseButtons.forEach((btn) => {
                    if (btn.getAttribute('data-checked') === 'true') checked++;
                });
                doseCounter.textContent = checked + ' de ' + doseButtons.length + ' tomadas';
            }

            doseButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const isChecked = btn.getAttribute('data-checked') === 'true';
                    const next = !isChecked;
                    btn.setAttribute('data-checked', String(next));

                    const circle = btn.querySelector('.dose-check');
                    const badge = btn.querySelector('.dose-badge');

                    if (next) {
                        btn.className = 'dose-item flex w-full items-center justify-between rounded-2xl border border-[#0C6E63]/25 bg-[#D7F2EB]/45 px-4 py-3 text-left transition hover:bg-[#D7F2EB]/70';
                        circle.className = 'dose-check flex h-6 w-6 items-center justify-center rounded-full bg-[#0C6E63] text-white transition';
                        badge.className = 'dose-badge rounded-full bg-[#0C6E63]/15 px-2.5 py-0.5 text-[11px] font-bold text-[#0C6E63]';
                        badge.textContent = 'Tomada';
                    } else {
                        btn.className = 'dose-item flex w-full items-center justify-between rounded-2xl border border-[#141923]/10 bg-[#FAF8F4] px-4 py-3 text-left transition hover:border-[#0B4F9C]/35 hover:bg-[#DCEAFF]/30';
                        circle.className = 'dose-check flex h-6 w-6 items-center justify-center rounded-full border-2 border-[#141923]/25 bg-white text-transparent transition';
                        badge.className = 'dose-badge rounded-full bg-[#FBEBD7] px-2.5 py-0.5 text-[11px] font-bold text-[#A65A17]';
                        badge.textContent = 'Pendente';
                    }
                    updateDoseCounter();
                });
            });

            // 3. Interactive Mood Check-in
            const moodChips = document.querySelectorAll('.mood-chip');
            const moodFeedback = document.getElementById('mood-feedback');

            moodChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    const mood = chip.getAttribute('data-mood');
                    moodFeedback.textContent = 'Registrado: ' + mood;
                    moodChips.forEach((c) => {
                        if (c === chip) {
                            c.className = 'mood-chip rounded-full bg-[#0B4F9C] px-3.5 py-1.5 text-xs font-semibold text-white transition';
                        } else {
                            c.className = 'mood-chip rounded-full bg-[#F3EFE7] px-3.5 py-1.5 text-xs font-semibold text-[#4B5565] transition hover:bg-[#DCEAFF] hover:text-[#0B4F9C]';
                        }
                    });
                });
            });

            // 4. Interactive Weekly Schedule in Bento Card
            const schedules = {
                seg: [
                    { time: '09:30', title: 'Fonoaudiologia', place: 'Clínica Acolher • Sala 2', tag: 'Terapia' },
                    { time: '15:00', title: 'Psicologia ABA', place: 'Espaço Crescer', tag: 'Terapia' }
                ],
                ter: [
                    { time: '14:30', title: 'Terapia Ocupacional', place: 'Integração Sensorial', tag: 'Terapia' },
                    { time: '17:30', title: 'Natação adaptada', place: 'Academia Vida', tag: 'Atividade' }
                ],
                qua: [
                    { time: '10:00', title: 'Neuropediatra (Retorno)', place: 'Dr. Marcos Lima', tag: 'Consulta' },
                    { time: '15:30', title: 'Fonoaudiologia', place: 'Clínica Acolher • Sala 2', tag: 'Terapia' }
                ],
                qui: [
                    { time: '14:00', title: 'Psicopedagogia', place: 'Apoio escolar e rotina', tag: 'Terapia' },
                    { time: '16:30', title: 'Musicoterapia', place: 'Estúdio Som & Calma', tag: 'Atividade' }
                ],
                sex: [
                    { time: '09:00', title: 'Terapia Ocupacional', place: 'Integração Sensorial', tag: 'Terapia' },
                    { time: '16:00', title: 'Revisão semanal no diário', place: 'Compartilhar com a equipe', tag: 'Rotina' }
                ]
            };

            const agendaList = document.getElementById('agenda-list');
            const dayBtns = document.querySelectorAll('.day-btn');

            function renderDay(dayKey) {
                const items = schedules[dayKey] || [];
                agendaList.innerHTML = items.map((item) => `
                    <div class="flex items-center justify-between rounded-2xl border border-[#141923]/[0.07] bg-[#FAF8F4] px-4 py-3">
                        <div class="flex items-center gap-3.5">
                            <span class="font-mono-meta rounded-xl bg-white px-2.5 py-1 text-xs font-semibold text-[#0B4F9C] shadow-xs">${item.time}</span>
                            <div>
                                <p class="text-sm font-bold text-[#141923]">${item.title}</p>
                                <p class="text-xs text-[#4B5565]">${item.place}</p>
                            </div>
                        </div>
                        <span class="hidden rounded-full bg-[#DCEAFF]/70 px-2.5 py-0.5 text-[11px] font-semibold text-[#0B4F9C] sm:inline-block">${item.tag}</span>
                    </div>
                `).join('');
            }

            dayBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const key = btn.getAttribute('data-day');
                    dayBtns.forEach((b) => {
                        if (b === btn) {
                            b.className = 'day-btn rounded-lg bg-[#0B4F9C] px-2.5 py-1 text-xs font-bold text-white transition';
                        } else {
                            b.className = 'day-btn rounded-lg bg-[#F3EFE7] px-2.5 py-1 text-xs font-bold text-[#4B5565] transition hover:bg-[#DCEAFF]';
                        }
                    });
                    renderDay(key);
                });
            });

            renderDay('seg');
        })();
    </script>
</body>
</html>
