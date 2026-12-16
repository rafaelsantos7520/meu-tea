@extends('admin.layouts.admin')

@section('title', 'Usuários')

@section('content')
    <div>
        <h1 class="font-display text-2xl font-bold text-[#191C21]">Usuários cadastrados</h1>
        <p class="mt-1 text-sm text-slate-500">Responsáveis cadastrados no aplicativo Meu Mundo TEA.</p>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por nome ou e-mail..." class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm sm:w-80">
        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Buscar</button>
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Responsável</th>
                        <th class="px-4 py-3">Login</th>
                        <th class="px-4 py-3">Crianças</th>
                        <th class="px-4 py-3">Cadastro</th>
                        <th class="px-4 py-3 text-right">Detalhes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <p class="font-bold text-[#191C21]">
                                    {{ $user->name }}
                                    @if ($user->is_admin)
                                        <span class="ml-1.5 rounded-full bg-[#E8F1FC] px-2 py-0.5 text-[10px] font-bold text-[#004D99]">Admin</span>
                                    @endif
                                </p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold uppercase text-slate-600">
                                {{ $user->oauth_provider ?? 'e-mail' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-700">
                                {{ $user->children_count }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">
                                {{ $user->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-xs font-bold text-[#004D99] hover:underline">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Nenhum usuário encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
@endsection
