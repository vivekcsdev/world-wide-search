<?php

namespace App\Models;

use App\Jobs\SyncSearchIndex;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Faq extends Model
{
    use Searchable,HasFactory;

    protected $fillable = ['title', 'content'];

    public function toSearchableArray()
    {
        return [
            'question' => $this->question,
            'answer' => $this->answer,
        ];
    }

    protected static function booted()
    {
        static::created(function ($faq) {
            // Dispatch job when a new blog post is created
            SyncSearchIndex::dispatch($faq);
        });

        static::updated(function ($faq) {
            // Dispatch job when a blog post is updated
            SyncSearchIndex::dispatch($faq);
        });

        static::deleted(function ($faq) {
            // Optional: remove from index
            $faq->unsearchable();
        });
    }
}
