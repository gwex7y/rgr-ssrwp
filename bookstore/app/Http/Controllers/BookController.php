<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Нужно для работы со строками в map, если понадобится

class BookController extends Controller
{
    /**
     * Показать список книг (Главная страница)
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Поиск
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Фильтр по категории
        if ($request->has('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Показать одну книгу
     */
    public function show(Book $book)
    {
        $book->load(['category', 'reviews.user']);
        return view('books.show', compact('book'));
    }

    /**
     * Форма создания книги (Только админ)
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Сохранение новой книги (Только админ)
     */
    public function store(Request $request)
    {
        // 1. Валидация
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048', // макс 2Мб
        ]);

        // 2. Загрузка картинки
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        // 3. Сохранение в БД
        Book::create($validated);

        return redirect()->route('home')->with('success', 'Книга успешно добавлена!');
    }

    /**
     * Статистика (Работа с коллекциями - ЭТАП 9)
     * Именно этого метода не хватало!
     */
    public function statistics()
    {
        // Получаем ВСЕ книги в одну коллекцию
        $books = Book::with('category')->get();

        // 1. Фильтрация данных (filter)
        // Пример: выбираем дорогие книги (дороже 1000р)
        $expensiveBooks = $books->filter(function ($book) {
            return $book->price > 1000;
        });

        // 2. Группировка данных (groupBy)
        // Пример: группируем книги по названию категории
        $booksByCategory = $books->groupBy('category.name');

        // 3. Преобразование данных (map)
        // Пример: формируем коллекцию для прайс-листа (название и цена с НДС 20%)
        $priceList = $books->map(function ($book) {
            return [
                'title' => $book->title,
                'price_original' => $book->price,
                'price_tax' => round($book->price * 1.2, 2) // Цена + 20%
            ];
        });

        // 4. Получение списка значений (pluck)
        // Просто список всех авторов
        $authors = $books->pluck('author')->unique();

        return view('admin.stats', compact(
            'expensiveBooks', 
            'booksByCategory', 
            'priceList', 
            'authors',
            'books'
        ));
    }
}