<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'author_id',
        'author_name',
        'author_title',
        'author_avatar',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'reading_time',
        'meta_title',
        'meta_description',
        'views_count',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'reading_time' => 'integer',
            'views_count' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Category relation.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    /**
     * Author relation.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get display author name.
     */
    public function getAuthorDisplayNameAttribute(): string
    {
        if (!empty($this->attributes['author_name'])) {
            return $this->attributes['author_name'];
        }
        if ($this->author && !empty($this->author->name)) {
            return $this->author->name;
        }
        return Setting::get('blog_author_default_name', 'Dhruv Gajera');
    }

    /**
     * Get display author title / role.
     */
    public function getAuthorDisplayTitleAttribute(): string
    {
        if (!empty($this->attributes['author_title'])) {
            return $this->attributes['author_title'];
        }
        return Setting::get('blog_author_default_title', 'B2B Strategy & Technical Marketing Director');
    }

    /**
     * Get display author avatar URL.
     */
    public function getAuthorDisplayAvatarAttribute(): string
    {
        if (!empty($this->attributes['author_avatar'])) {
            return $this->attributes['author_avatar'];
        }
        if ($this->author && !empty($this->author->avatar)) {
            return $this->author->avatar;
        }
        return Setting::get('blog_author_default_avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&h=120&q=80');
    }

    /**
     * Scope published posts.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('published_at', 'desc');
    }

    /**
     * Scope featured posts.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->where('is_published', true)->orderBy('published_at', 'desc');
    }
}

