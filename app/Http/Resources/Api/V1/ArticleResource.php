<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Article */
class ArticleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'topic' => $this->topic->value,
            'title' => $this->title,
            'summary' => $this->summary,
            'body' => $this->body,
            'key_points' => $this->key_points ?? [],
            'read_time_minutes' => $this->read_time_minutes,
            'icon' => $this->icon,
            'is_featured' => $this->is_featured,
            'is_bookmarked' => (bool) $this->getAttribute('is_bookmarked'),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
