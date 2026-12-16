@extends('admin.layouts.admin')

@section('title', 'Notificações')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-[#191C21]">Disparar notificação</h1>
            <p class="mt-1 text-sm text-slate-500">Envie um aviso para todos os responsáveis cadastrados no aplicativo.</p>
        </div>
        <div class="flex gap-3 text-xs font-bold">
            <span class="rounded-full bg-[#E8F1FC] px-3 py-1.5 text-[#004D99]">{{ $stats['users'] }} usuário(s)</span>
            <span class="rounded-full bg-[#E4F5EC] px-3 py-1.5 text-[#0F7B4F]">{{ $stats['devices'] }} aparelho(s) com push</span>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.notifications.broadcast') }}" class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-7">
            @csrf

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Título da notificação *</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="120" required placeholder="Ex.: Novo artigo sobre rotina sensorial" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
                </div>

                <div>
                    <label for="body" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Mensagem *</label>
                    <textarea id="body" name="body" rows="4" maxlength="500" required placeholder="Escreva uma mensagem clara e acolhedora para os responsáveis..." class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">{{ old('body') }}</textarea>
                </div>

                <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
                    <input type="checkbox" name="send_push" value="1" checked class="rounded border-slate-300">
                    Enviar também como Push Notification (Expo) para aparelhos registrados
                </label>
            </div>

            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                <button type="submit" class="rounded-xl bg-[#004D99] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#003d7a]">
                    Disparar para todos
                </button>
            </div>
        </form>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-5">
            <h2 class="font-display text-lg font-bold text-[#191C21]">Últimos avisos enviados</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recentBroadcasts as $item)
                    <div class="py-3">
                        <p class="text-sm font-bold text-[#191C21]">{{ $item->title }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $item->body }}</p>
                        <p class="mt-1 text-[11px] text-slate-400">{{ $item->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Nenhum aviso geral enviado ainda.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
