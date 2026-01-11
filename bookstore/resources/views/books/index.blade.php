@extends('layouts.app')

@section('content')
<div class="container">
    
    {{-- Вывод сообщений об успехе --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Сайдбар -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">Поиск</div>
                <div class="card-body">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Название..." value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Go</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Категории</div>
                <ul class="list-group list-group-flush">
                    <a href="{{ route('home') }}" class="list-group-item list-group-item-action {{ !request('category_id') ? 'active' : '' }}">
                        Все книги
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('home', ['category_id' => $category->id]) }}" 
                           class="list-group-item list-group-item-action {{ request('category_id') == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Список книг -->
        <div class="col-md-9">
            
            {{-- Кнопки для Админа --}}
            @auth
                @if(Auth::user()->isAdmin())
                    <div class="mb-3 text-end">
                        {{-- Кнопка Статистики (Коллекции) --}}
                        <a href="{{ route('admin.stats') }}" class="btn btn-info text-white me-2">
                            📊 Статистика
                        </a>
                        
                        {{-- Кнопка Добавления книги --}}
                        <a href="{{ route('books.create') }}" class="btn btn-success">
                            + Добавить книгу
                        </a>
                    </div>
                @endif
            @endauth

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse($books as $book)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <!-- Обложка -->
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div style="height: 200px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                    📖 Нет обложки
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h5>
                                <p class="card-text small text-muted">{{ $book->author }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5 fw-bold">{{ $book->price }} ₽</span>
                                        <span class="badge bg-warning text-dark">★ {{ number_format($book->rating, 2) }}</span>
                                    </div>
                                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-primary w-100 mt-2">Подробнее</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Книги не найдены.</div>
                    </div>
                @endforelse
            </div>

            <!-- Пагинация -->
            <div class="mt-4">
                {{ $books->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection