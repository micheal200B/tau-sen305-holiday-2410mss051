<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'category_id', 'title', 'body', 'status'];
    protected $casts = ['published_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn ($post) => $post->slug = Str::slug($post->title).'-'.Str::lower(Str::random(6)));
        static::saving(function ($post) {
            $post->published_at = $post->status === 'published' ? ($post->published_at ?? now()) : null;
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function comments() { return $this->hasMany(Comment::class); }

    // Published posts, optionally filtered by category slug and search term
    public function scopeListed($query, $category = null, $search = null)
    {
        return $query->where('status', 'published')
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($search, fn ($q) => $q->where(fn ($s) => $s->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%")))
            ->latest('published_at');
    }
}
