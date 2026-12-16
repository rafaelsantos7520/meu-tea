@extends('admin.layouts.admin')

@section('title', $user->name)

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-[#191C21]">{{ $user->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $user->email }} · Cadastro em {{ $user->created_at?->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800">← Voltar</a>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="font-display text-lg font-bold text-[#191C21]">Crianças vinculadas ({{ $user->children->count() }})</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            @forelse ($user->children as $child)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-display text-base font-bold text-[#191C21]">{{ $child->name }}</p>
                        @if ($child->support_level)
                            <span class="rounded-full bg-[#E8F1FC] px-2.5 py-0.5 text-xs font-bold text-[#004D99]">
                                {{ $child->support_level->label() }}
                            </span>
                        @endif
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-slate-600">
                        <p>Compromissos: <strong>{{ $child->appointments_count }}</strong></p>
                        <p>Medicações: <strong>{{ $child->medications_count }}</strong></p>
                        <p>Exames/Receitas: <strong>{{ $child->medical_records_count }}</strong></p>
                        <p>Diário: <strong>{{ $child->diary_entries_count }}</strong></p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Nenhuma criança cadastrada por este usuário.</p>
            @endforelse
        </div>
    </div>
@endsection
