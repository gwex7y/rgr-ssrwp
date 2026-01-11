<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        // 1. Валидация (проверка данных)
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|min:5|max:1000',
        ]);

        // 2. Сохранение отзыва
        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating' => $request->rating,
            'text' => $request->text
        ]);

        // 3. Пересчет среднего рейтинга книги
        $newRating = $book->reviews()->avg('rating');
        $book->update(['rating' => $newRating]);

        return redirect()->back()->with('success', 'Спасибо за ваш отзыв!');
    }
}