@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Сообщения об успехе (например, товар добавлен в корзину или отзыв отправлен) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Хлебные крошки (Навигация) --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $book->title }}</li>
        </ol>
    </nav>

    {{-- Верхняя часть: Информация о книге --}}
    <div class="row">
        <div class="col-md-4">
            {{-- Если есть картинка - показываем, если нет - заглушка --}}
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded shadow-sm" alt="{{ $book->title }}">
            @else
                <div style="height: 400px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 2rem; border-radius: 5px;">
                    📖 Обложка
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <h1>{{ $book->title }}</h1>
            <h4 class="text-muted">{{ $book->author }}</h4>
            
            <div class="mb-3">
                <span class="badge bg-secondary">{{ $book->category->name }}</span>
                <span class="badge bg-warning text-dark">★ {{ number_format($book->rating, 2) }} / 5</span>
            </div>
            
            <h2 class="text-primary mb-4">{{ $book->price }} ₽</h2>
            
            <p class="lead">{{ $book->description }}</p>
            
            <hr>
            
            {{-- Кнопка добавления в корзину --}}
            <a href="{{ route('cart.add', $book->id) }}" class="btn btn-success btn-lg">
                Добавить в корзину
            </a>
        </div>
    </div>

    <hr class="my-5">

    {{-- Нижняя часть: Отзывы --}}
    <div class="row">
        {{-- Список существующих отзывов --}}
        <div class="col-md-8">
            <h3 class="mb-4">Отзывы покупателей ({{ $book->reviews->count() }})</h3>

            @forelse($book->reviews as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="card-subtitle mb-2 fw-bold">{{ $review->user->name }}</h6>
                            <span class="text-warning">
                                {{-- Рисуем звездочки --}}
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $review->rating) ★ @else ☆ @endif
                                @endfor
                            </span>
                        </div>
                        <p class="card-text mt-2">{{ $review->text }}</p>
                        <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                    </div>
                </div>
            @empty
                <div class="alert alert-light border">
                    Пока нет отзывов. Будьте первым, кто оценит эту книгу!
                </div>
            @endforelse
        </div>

        {{-- Форма добавления нового отзыва --}}
        <div class="col-md-4">
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h5 class="card-title">Оставить отзыв</h5>
                    
                    @auth
                        <form action="{{ route('reviews.store', $book->id) }}" method="POST">
                            @csrf
                            
                            {{-- Выбор оценки --}}
                            <div class="mb-3">
                                <label class="form-label">Ваша оценка</label>
                                <select name="rating" class="form-select">
                                    <option value="5">5 - Отлично</option>
                                    <option value="4">4 - Хорошо</option>
                                    <option value="3">3 - Нормально</option>
                                    <option value="2">2 - Плохо</option>
                                    <option value="1">1 - Ужасно</option>
                                </select>
                            </div>

                            {{-- Текст отзыва --}}
                            <div class="mb-3">
                                <label class="form-label">Комментарий</label>
                                <textarea name="text" class="form-control" rows="3" required placeholder="Поделитесь впечатлениями..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Отправить</button>
                        </form>
                    @else
                        <p class="text-muted">Пожалуйста, <a href="{{ route('login') }}">войдите</a>, чтобы оставить отзыв.</p>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Войти</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection