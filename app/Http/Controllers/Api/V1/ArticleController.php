<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ArticleTopic;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ArticleResource;
use App\Models\Article;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'topic' => ['nullable', Rule::enum(ArticleTopic::class)],
            'bookmarked' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $topic = $validated['topic'] ?? 'all';
        $bookmarked = filter_var($validated['bookmarked'] ?? false, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
        $featured = filter_var($validated['featured'] ?? false, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';

        $payload = AppCache::rememberUser($user->id, "articles:{$topic}:b{$bookmarked}:f{$featured}", function () use ($request, $user, $topic, $bookmarked, $featured): array {
            $bookmarkedIds = $user->bookmarkedArticles()->pluck('articles.id')->all();

            $articles = Article::query()
                ->whereNotNull('published_at')
                ->when($topic !== 'all', fn ($query) => $query->where('topic', $topic))
                ->when($featured === '1', fn ($query) => $query->where('is_featured', true))
                ->when($bookmarked === '1', fn ($query) => $query->whereIn('id', $bookmarkedIds ?: [-1]))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get()
                ->each(function (Article $article) use ($bookmarkedIds): void {
                    $article->setAttribute('is_bookmarked', in_array($article->id, $bookmarkedIds, true));
                });

            return ['data' => ArticleResource::collection($articles)->resolve($request)];
        }, AppCache::ARTICLES_TTL_SECONDS);

        return response()->json($payload);
    }

    public function show(Request $request, Article $article): ArticleResource
    {
        $isBookmarked = $request->user()
            ->bookmarkedArticles()
            ->where('articles.id', $article->id)
            ->exists();

        $article->setAttribute('is_bookmarked', $isBookmarked);

        return new ArticleResource($article);
    }

    public function bookmark(Request $request, Article $article): JsonResponse
    {
        $request->user()->bookmarkedArticles()->syncWithoutDetaching([$article->id]);
        AppCache::invalidateUser($request->user()->id);

        return response()->json([
            'article_id' => $article->id,
            'is_bookmarked' => true,
        ]);
    }

    public function unbookmark(Request $request, Article $article): JsonResponse
    {
        $request->user()->bookmarkedArticles()->detach($article->id);
        AppCache::invalidateUser($request->user()->id);

        return response()->json([
            'article_id' => $article->id,
            'is_bookmarked' => false,
        ]);
    }
}
