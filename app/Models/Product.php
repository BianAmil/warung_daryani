<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'category_label',
        'short_desc',
        'hero_desc',
        'image',
        'thumbs',
        'usage_intro',
        'steps',
        'storage_note',
        'specs',
        'faqs',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'thumbs' => 'array',
        'steps' => 'array',
        'specs' => 'array',
        'faqs' => 'array',
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1000&q=80';
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }
}
