<?php

namespace App\Models;

use App\Enums\ArticleTopic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'topic',
        'title',
        'summary',
        'body',
        'key_points',
        'read_time_minutes',
        'icon',
        'is_featured',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'topic' => ArticleTopic::class,
            'key_points' => 'array',
            'read_time_minutes' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'article_bookmarks')
            ->withPivot('created_at');
    }
}
