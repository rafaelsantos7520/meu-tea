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
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif;
        }

        .font-mono-label {
            font-family: 'Red Hat Mono', ui-monospace, monospace;
        }
    </style>
</head>
<body class="antialiased selection:bg-[#004D99] selection:text-white">
    <!-- Header -->
    <header class="sticky top-0 z-30 border-b border-[#C2C6D4]/50 bg-[#F9F9FF]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#004D99] text-white shadow-sm">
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
                <a href="#funcionalidades" class="transition hover:text-[#004D99]">Funcionalidades</a>
                <a href="#sobre" class="transition hover:text-[#004D99]">Para quem é</a>
                <a href="#baixar" class="transition hover:text-[#004D99]">Baixar o app</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="/up" class="inline-flex items-center gap-2 rounded-full border border-[#0F7B4F]/20 bg-[#E4F5EC] px-3 py-1.5 text-xs font-bold text-[#0F7B4F] transition hover:bg-[#d3efe0]">
                    <span class="h-2 w-2 rounded-full bg-[#0F7B4F]"></span>
                    API Online
                </a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section class="relative overflow-hidden py-12 sm:py-16 lg:py-24">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-96 bg-gradient-to-b from-[#E8F1FC]/70 to-transparent"></div>

            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F1FC] px-3.5 py-1.5 text-xs font-bold text-[#0D5BB5]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0D5BB5]"></span>
                        Apoio diário para famílias no espectro autista
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-[#191C21] sm:text-5xl sm:leading-[1.12]">
                        A rotina, a saúde e a evolução do seu filho em um só lugar.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-[#424752] sm:text-lg">
                        O <strong class="text-[#191C21]">Meu Mundo TEA</strong> ajuda mães, pais e cuidadores a organizar
                        terapias, acompanhar medicações, guardar exames e registrar conquistas diárias — com calma,
                        clareza e tudo sempre à mão.
                    </p>

                    <!-- Store Buttons (Em breve) -->
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            title="Em breve na Google Play"
                            class="group inline-flex min-h-[56px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#C2C6D4] bg-[#FFFFFF] px-5 py-3 text-left opacity-80 shadow-sm"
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
                            class="group inline-flex min-h-[56px] cursor-not-allowed items-center gap-3.5 rounded-2xl border border-[#C2C6D4] bg-[#FFFFFF] px-5 py-3 text-left opacity-80 shadow-sm"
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

                    <p class="mt-3 text-xs text-[#727783]">
                        Aplicativo mobile em fase final de preparação para publicação nas lojas Android e iOS.
                    </p>
                </div>

                <!-- App Preview Mockup -->
                <div class="lg:col-span-5">
                    <div class="mx-auto max-w-sm rounded-[28px] border border-[#C2C6D4]/80 bg-[#FFFFFF] p-4 shadow-xl shadow-[#004D99]/10">
                        <div class="rounded-[20px] bg-[#F9F9FF] p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-[#424752]">Hoje • Quarta-feira</span>
                                    <h2 class="font-display text-lg font-bold text-[#191C21]">Olá, família</h2>
                                </div>
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#DAE5FF] text-xs font-bold text-[#004D99]">
                                    TEA
                                </span>
                            </div>

                            <!-- Card 1: Próxima terapia -->
                            <div class="mt-4 rounded-2xl border border-[#C2C6D4]/50 bg-[#FFFFFF] p-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-[#E8F1FC] px-2.5 py-0.5 text-[11px] font-bold text-[#0D5BB5]">
                                        Agenda
                                    </span>
                                    <span class="font-mono-label text-xs text-[#424752]">14:30</span>
                                </div>
                                <p class="mt-2 font-display text-sm font-bold text-[#191C21]">Terapia Ocupacional</p>
                                <p class="mt-0.5 text-xs text-[#424752]">Clínica Acolher • Lembrete ativo</p>
                            </div>

                            <!-- Card 2: Medicação -->
                            <div class="mt-3 rounded-2xl border border-[#C2C6D4]/50 bg-[#FFFFFF] p-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-[#E4F5EC] px-2.5 py-0.5 text-[11px] font-bold text-[#0F7B4F]">
                                        Saúde
                                    </span>
                                    <span class="text-xs font-bold text-[#0F7B4F]">Dose tomada</span>
                                </div>
                                <p class="mt-2 font-display text-sm font-bold text-[#191C21]">Acompanhamento diário</p>
                                <p class="mt-0.5 text-xs text-[#424752]">Horários, exames e histórico médico</p>
                            </div>

                            <!-- Card 3: Conteúdo -->
                            <div class="mt-3 rounded-2xl border border-[#C2C6D4]/50 bg-[#FFFFFF] p-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-[#FEF4DC] px-2.5 py-0.5 text-[11px] font-bold text-[#9A5B00]">
                                        Notícias &amp; Dicas
                                    </span>
                                    <span class="text-xs text-[#424752]">Novo</span>
                                </div>
                                <p class="mt-2 font-display text-sm font-bold text-[#191C21]">Comunicação alternativa na rotina</p>
                                <p class="mt-0.5 text-xs text-[#424752]">Orientações práticas para o dia a dia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Funcionalidades -->
        <section id="funcionalidades" class="border-t border-[#C2C6D4]/40 bg-[#F2F3FB] py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#004D99]">O que o app oferece</span>
                    <h2 class="mt-2 text-2xl font-bold text-[#191C21] sm:text-3xl">
                        Tudo pensado para facilitar a rotina da família
                    </h2>
                    <p class="mt-3 text-base text-[#424752]">
                        Sem telas complicadas. Cada módulo foi desenhado para dar tranquilidade nos dias mais corridos.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <!-- Feature 1 -->
                    <article class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#E8F1FC] px-3 py-1 text-xs font-bold text-[#0D5BB5]">
                            Agenda e lembretes
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-[#191C21]">Organize sua rotina</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Cadastre os dias e horários das terapias, consultas médicas e atividades escolares do seu filho,
                            recebendo lembretes tranquilos antes de cada compromisso.
                        </p>
                    </article>

                    <!-- Feature 2 -->
                    <article class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#E4F5EC] px-3 py-1 text-xs font-bold text-[#0F7B4F]">
                            Saúde e evolução
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-[#191C21]">Acompanhe a evolução</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Controle medicações e doses diárias, guarde resultados de exames, registre medidas de crescimento
                            e anote observações importantes no diário.
                        </p>
                    </article>

                    <!-- Feature 3 -->
                    <article class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-6 shadow-sm">
                        <span class="inline-flex rounded-full bg-[#FEF4DC] px-3 py-1 text-xs font-bold text-[#9A5B00]">
                            Notícias sobre TEA
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-[#191C21]">Conteúdos confiáveis</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#424752]">
                            Leia artigos selecionados sobre autismo, avanços nas terapias, direitos e dicas práticas para
                            aplicar em casa, salvando seus favoritos.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Para quem é -->
        <section id="sobre" class="py-16 sm:py-20">
            <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="lg:col-span-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#006A61]">Para quem é</span>
                    <h2 class="mt-2 text-2xl font-bold text-[#191C21] sm:text-3xl">
                        Feito para mães, pais e cuidadores que carregam mil informações na cabeça
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-[#424752]">
                        Quem acompanha uma criança no TEA sabe como é difícil conciliar fonoaudiologia, terapia
                        ocupacional, psicologia, receitas, alergias, horários de medicação e recados médicos em papéis
                        ou grupos de mensagens.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-[#424752]">
                        O <strong class="text-[#191C21]">Meu Mundo TEA</strong> centraliza o perfil completo da criança,
                        nível de suporte, alergias e toda a rotina de cuidados em um ambiente seguro e acolhedor.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-6">
                    <div class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-5">
                        <p class="font-display text-base font-bold text-[#004D99]">Perfil da criança</p>
                        <p class="mt-1.5 text-sm text-[#424752]">
                            Informações essenciais, nível de suporte e alergias sempre acessíveis em consultas.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-5">
                        <p class="font-display text-base font-bold text-[#006A61]">Diário de evolução</p>
                        <p class="mt-1.5 text-sm text-[#424752]">
                            Registre pequenas vitórias, crises, sono ou alimentação para compartilhar com a equipe médica.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-5">
                        <p class="font-display text-base font-bold text-[#793F00]">Controle de doses</p>
                        <p class="mt-1.5 text-sm text-[#424752]">
                            Marque facilmente quando cada dose do dia foi administrada e evite esquecimentos.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-[#C2C6D4]/60 bg-[#FFFFFF] p-5">
                        <p class="font-display text-base font-bold text-[#0D5BB5]">Visual acolhedor</p>
                        <p class="mt-1.5 text-sm text-[#424752]">
                            Cores suaves, tipografia legível e organização limpa pensada para reduzir o cansaço visual.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Baixar CTA -->
        <section id="baixar" class="border-t border-[#C2C6D4]/40 bg-[#004D99] py-14 text-white sm:py-16">
            <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-bold sm:text-3xl">Em breve nas lojas de aplicativos</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#DAE5FF] sm:text-base">
                        Estamos finalizando os últimos ajustes do Meu Mundo TEA para disponibilizar o download gratuito no
                        Android e no iOS.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        class="inline-flex min-h-[52px] cursor-not-allowed items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-5 py-2.5 text-left text-white/90"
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
                        class="inline-flex min-h-[52px] cursor-not-allowed items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-5 py-2.5 text-left text-white/90"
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
</body>
</html>
