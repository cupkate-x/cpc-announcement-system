<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Category constants for filtering
     */
    const CATEGORY_EVENT    = 'Event';
    const CATEGORY_NEWS     = 'News';
    const CATEGORY_REMINDER = 'Reminder';

    public static array $categories = [
        self::CATEGORY_EVENT,
        self::CATEGORY_NEWS,
        self::CATEGORY_REMINDER,
    ];

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'content',
        'category',
        'is_highlighted',
        'user_id',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_highlighted' => 'boolean',
        'published_at'   => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /**
     * Scope: filter by search term (title or content)
     */
    public function scopeSearch($query, ?string $term)
    {
        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /**
     * Scope: filter by category
     */
    public function scopeByCategory($query, ?string $category)
    {
        if ($category && in_array($category, self::$categories)) {
            $query->where('category', $category);
        }

        return $query;
    }

    /**
     * Scope: latest first
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // ─── Accessors ────────────────────────────────────────────────────

    /**
     * Return the category badge CSS class
     */
    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_EVENT    => 'badge-event',
            self::CATEGORY_NEWS     => 'badge-news',
            self::CATEGORY_REMINDER => 'badge-reminder',
            default                 => 'badge-default',
        };
    }

    /**
     * Return a short excerpt of the content
     */
    public function getExcerptAttribute(): string
    {
        return \Str::limit(strip_tags($this->content), 120);
    }
}
