<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'featured_image',
        'featured_image_alt',
        'excerpt',
        'content',
        'status',
        'author_id',
        'published_at',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'faq_json',
        'key_takeaways',
        'reading_time',
        'canonical_url',
    ];

    protected $casts = [
        'faq_json' => 'array',
        'key_takeaways' => 'array',
        'published_at' => 'datetime',
        'reading_time' => 'integer',
    ];

    /**
     * Relationship with author (User)
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope for active published blogs only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Calculate estimated reading time in minutes
     */
    public static function estimateReadingTime(?string $html): int
    {
        if (empty($html)) {
            return 1;
        }
        $words = str_word_count(strip_tags($html));
        return max(1, (int) ceil($words / 200));
    }

    /**
     * Get image URL safely
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->featured_image)) {
            if (Str::startsWith($this->featured_image, ['http://', 'https://'])) {
                return $this->featured_image;
            }
            return asset($this->featured_image);
        }
        return 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=1200&auto=format&fit=crop&q=80';
    }

    /**
     * Check if blog is active and published
     */
    public function isPublished(): bool
    {
        return $this->status === 'active' && $this->published_at !== null && $this->published_at->lte(now());
    }
}
