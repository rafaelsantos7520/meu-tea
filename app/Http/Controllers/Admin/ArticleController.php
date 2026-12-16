<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleTopic;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\AppCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $topic = (string) $request->query('topic', '');

        $articles = Article::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->when($topic !== '', fn ($query) => $query->where('topic', $topic))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'topics' => ArticleTopic::cases(),
            'search' => $search,
            'selectedTopic' => $topic,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create', [
            'article' => new Article([
                'read_time_minutes' => 4,
                'icon' => 'auto_stories',
                'is_featured' => false,
                'key_points' => [],
            ]),
            'topics' => ArticleTopic::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);

        Article::query()->create($data);
        AppCache::invalidateArticles();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artigo criado com sucesso.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'topics' => ArticleTopic::cases(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateArticle($request, $article);

        $article->update($data);
        AppCache::invalidateArticles();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artigo atualizado com sucesso.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        AppCache::invalidateArticles();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artigo removido.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?Article $article = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('articles', 'slug')->ignore($article?->id),
            ],
            'topic' => ['required', Rule::enum(ArticleTopic::class)],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['nullable', 'string'],
            'key_points_text' => ['nullable', 'string'],
            'read_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $slug = filled($validated['slug'] ?? null)
            ? Str::slug((string) $validated['slug'])
            : $this->uniqueSlug($validated['title'], $article?->id);

        $keyPoints = array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) ($validated['key_points_text'] ?? '')) ?: []
        )));

        $isPublished = $request->boolean('is_published');

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'topic' => $validated['topic'],
            'summary' => $validated['summary'],
            'body' => $validated['body'] ?? null,
            'key_points' => $keyPoints,
            'read_time_minutes' => (int) $validated['read_time_minutes'],
            'icon' => filled($validated['icon'] ?? null) ? $validated['icon'] : 'auto_stories',
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $isPublished ? ($article?->published_at ?? now()) : null,
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artigo';
        $slug = $base;
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
