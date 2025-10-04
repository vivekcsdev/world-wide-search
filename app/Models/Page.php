<?php

namespace App\Models;

use App\Jobs\SyncSearchIndex;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Page extends Model
{
    use Searchable,HasFactory;

    protected $fillable = ['title', 'content'];

    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
        ];
    }

    protected static function booted()
    {
        static::created(function ($page) {
            // Dispatch job when a new blog post is created
            SyncSearchIndex::dispatch($page);
        });

        static::updated(function ($page) {
            // Dispatch job when a blog post is updated
            SyncSearchIndex::dispatch($page);
        });

        static::deleted(function ($page) {
            // Optional: remove from index
            $page->unsearchable();
        });
    }
}
