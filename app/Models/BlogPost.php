<?php

namespace App\Models;

use App\Jobs\SyncSearchIndex;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class BlogPost extends Model
{
    use Searchable,HasFactory;

    protected $fillable = ['title', 'body', 'tags', 'published_at'];

    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'tags' => $this->tags,
            'published_at' => $this->published_at,
        ];
    }

    protected static function booted()
    {
        static::created(function ($blogPost) {
            // Dispatch job when a new blog post is created
            SyncSearchIndex::dispatch($blogPost);
        });

        static::updated(function ($blogPost) {
            // Dispatch job when a blog post is updated
            SyncSearchIndex::dispatch($blogPost);
        });

        static::deleted(function ($blogPost) {
            // Optional: remove from index
            $blogPost->unsearchable();
        });
    }

    
}
