<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    /**
     * Categories used throughout the CMS.
     */
    public const CATEGORIES = [
        'blog',
        'news',
        'publication',
        'event',
        'resource',
        'success-story',
        'training',
    ];

    /**
     * Available post statuses.
     */
    public const STATUSES = [
        'draft',
        'published',
    ];

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'featured_image',
        'category',
        'status',
        'published_at',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Model boot method.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {

            // Automatically generate a unique slug
            if (empty($post->slug)) {

                $slug = Str::slug($post->title);
                $originalSlug = $slug;
                $count = 1;

                while (self::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }

                $post->slug = $slug;
            }

            // Automatically set publish date
            if (
                $post->status === 'published' &&
                empty($post->published_at)
            ) {
                $post->published_at = now();
            }
        });

        static::updating(function ($post) {

            // If title changes, regenerate slug
            if ($post->isDirty('title')) {

                $slug = Str::slug($post->title);
                $originalSlug = $slug;
                $count = 1;

                while (
                    self::where('slug', $slug)
                        ->where('id', '!=', $post->id)
                        ->exists()
                ) {
                    $slug = $originalSlug . '-' . $count++;
                }

                $post->slug = $slug;
            }

            // Set publish date if published for the first time
            if (
                $post->status === 'published' &&
                empty($post->published_at)
            ) {
                $post->published_at = now();
            }
        });
    }

    /**
     * Relationship: Author.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Published posts.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Draft posts.
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Filter by category.
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Available CMS categories.
     */
    public static function categories(): array
    {
        return self::CATEGORIES;
    }

    /**
     * Available statuses.
     */
    public static function statuses(): array
    {
        return self::STATUSES;
    }

    /**
     * Get featured image URL.
     */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }

        return asset('storage/' . $this->featured_image);
    }

    /**
     * Human-readable category.
     */
    public function getCategoryLabelAttribute(): string
    {
        return ucwords(str_replace('-', ' ', $this->category));
    }

    /**
     * Human-readable status.
     */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    /**
     * Check if the post is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if the post is a draft.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }
}