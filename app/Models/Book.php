<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'description',
        'price',
        'cover',
        'rating',
        'rating_count',
        'sold_count',
        'searched_count',
        'section',
    ];

    protected $appends = ['cover_url'];

    public function getCoverUrlAttribute()
    {
        if (!$this->cover) {
            return null;
        }

        // Kalau cover sudah berupa link, return langsung
        if (str_starts_with($this->cover, 'http')) {
            return $this->cover;
        }

        // Kalau nama file, tambahkan path storage
        return asset('storage/' . $this->cover);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}