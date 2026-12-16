@extends('admin.layouts.admin')

@section('title', 'Novo Artigo')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="font-display text-2xl font-bold text-[#191C21]">Novo artigo TEA</h1>
        <a href="{{ route('admin.articles.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800">← Voltar</a>
    </div>

    <form method="POST" action="{{ route('admin.articles.store') }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf
        @include('admin.articles._form')

        <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.articles.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700">Cancelar</a>
            <button type="submit" class="rounded-xl bg-[#004D99] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#003d7a]">Salvar artigo</button>
        </div>
    </form>
@endsection
