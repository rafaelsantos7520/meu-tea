@php
    $topicLabels = [
        'voce-sabia' => 'Você sabia?',
        'direitos' => 'Direitos e Leis',
        'tratamentos' => 'Tratamentos',
    ];
    $keyPointsText = old('key_points_text', implode("\n", $article->key_points ?? []));
    $isPublished = old('title') !== null ? old('is_published') : (bool) $article->published_at;
    $isFeatured = old('title') !== null ? old('is_featured') : (bool) $article->is_featured;
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc pl-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Título *</label>
            <input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
        </div>

        <div>
            <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Slug (opcional — gerado automaticamente)</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $article->slug) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="topic" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Tópico *</label>
            <select id="topic" name="topic" required class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
                @foreach ($topics as $t)
                    <option value="{{ $t->value }}" @selected(old('topic', $article->topic?->value ?? $article->topic) === $t->value)>
                        {{ $topicLabels[$t->value] ?? $t->value }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="read_time_minutes" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Tempo de leitura (min) *</label>
            <input id="read_time_minutes" type="number" min="1" max="60" name="read_time_minutes" value="{{ old('read_time_minutes', $article->read_time_minutes ?? 4) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
        </div>

        <div>
            <label for="icon" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Ícone (Material Icons)</label>
            <input id="icon" type="text" name="icon" value="{{ old('icon', $article->icon ?? 'auto_stories') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">
        </div>
    </div>

    <div>
        <label for="summary" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Resumo *</label>
        <textarea id="summary" name="summary" rows="2" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">{{ old('summary', $article->summary) }}</textarea>
    </div>

    <div>
        <label for="body" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Conteúdo completo</label>
        <textarea id="body" name="body" rows="6" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">{{ old('body', $article->body) }}</textarea>
    </div>

    <div>
        <label for="key_points_text" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Pontos-chave (um por linha)</label>
        <textarea id="key_points_text" name="key_points_text" rows="4" placeholder="Ex.:&#10;Mantenha uma rotina visual previsível&#10;Combine os horários com os terapeutas" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#004D99] focus:outline-none">{{ $keyPointsText }}</textarea>
    </div>

    <div class="flex flex-wrap gap-6 pt-1">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked($isPublished) class="rounded border-slate-300">
            Publicado no app
        </label>

        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
            <input type="checkbox" name="is_featured" value="1" @checked($isFeatured) class="rounded border-slate-300">
            Destaque na tela Início
        </label>
    </div>
</div>
