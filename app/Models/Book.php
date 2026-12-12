<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'description',
        'price',
        'stock',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Helper URL gambar: dipanggil di Blade dengan $book->image_url
    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('assetsCeritaku/gambar/cerita1.png');
        }

        return str_starts_with($this->image, 'gambar/')
            ? asset('assetsCeritaku/' . $this->image)
            : asset('storage/' . $this->image);
    }
}