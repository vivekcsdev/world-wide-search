<?php

namespace App\Models;

use App\Jobs\SyncSearchIndex;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable,HasFactory;

    protected $fillable = ['name', 'description', 'category', 'price'];

    public function toSearchableArray()
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'price' => $this->price,
        ];
    }

    protected static function booted()
    {
        static::created(function ($product) {
            // Dispatch job when a new blog post is created
            SyncSearchIndex::dispatch($product);
        });

        static::updated(function ($product) {
            // Dispatch job when a blog post is updated
            SyncSearchIndex::dispatch($product);
        });

        static::deleted(function ($product) {
            // Optional: remove from index
            $product->unsearchable();
        });
    }
}
