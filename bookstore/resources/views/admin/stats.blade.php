@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Статистика магазина (Коллекции)</h1>
    
    <div class="row">
        <!-- Блок 1: Фильтрация -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-danger text-white">
                    1. Filter: Дорогие книги (> 1000 ₽)
                </div>
                <div class="card-body">
                    <p>Найдено книг: <strong>{{ $expensiveBooks->count() }}</strong></p>
                    <ul class="list-group list-group-flush">
                        @foreach($expensiveBooks->take(5) as $book)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $book->title }}</span>
                                <strong>{{ $book->price }} ₽</strong>
                            </li>
                        @endforeach
                        @if($expensiveBooks->count() > 5)
                            <li class="list-group-item text-muted">... и еще {{ $expensiveBooks->count() - 5 }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Блок 2: Группировка -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    2. GroupBy: Книги по категориям
                </div>
                <div class="card-body">
                    @foreach($booksByCategory as $categoryName => $books)
                        <div class="mb-2">
                            <strong>{{ $categoryName }}</strong>: {{ $books->count() }} шт.
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Блок 3: Map (Преобразование) -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    3. Map: Расчет НДС (+20%)
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Книга</th>
                                <th>Цена</th>
                                <th>С налогом</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($priceList->take(5) as $item)
                                <tr>
                                    <td>{{ Str::limit($item['title'], 20) }}</td>
                                    <td>{{ $item['price_original'] }}</td>
                                    <td>{{ $item['price_tax'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Блок 4: Pluck -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">
                    4. Pluck: Список авторов
                </div>
                <div class="card-body">
                    <p>Всего авторов: {{ $authors->count() }}</p>
                    <p class="small text-muted">
                        {{ $authors->take(10)->implode(', ') }}
                        {{ $authors->count() > 10 ? '...' : '' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection