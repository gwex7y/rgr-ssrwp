<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'author', 
        'description', 
        'price', 
        'cover_image', 
        'category_id',
        'rating'
    ];

    // Книга принадлежит категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // У книги много отзывов
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}