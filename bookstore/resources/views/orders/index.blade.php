@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Мои заказы</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <div>
                        <strong>Заказ #{{ $order->id }}</strong> 
                        <span class="text-muted">от {{ $order->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="badge bg-primary">{{ $order->status }}</span>
                        <span class="fs-5 ms-3 fw-bold">{{ $order->total_price }} ₽</span>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <thead>
                            <tr class="text-muted border-bottom">
                                <th>Книга</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                                <th class="text-end">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->book->title }}</td>
                                    <td>{{ $item->price }} ₽</td>
                                    <td>x {{ $item->quantity }}</td>
                                    <td class="text-end">{{ $item->price * $item->quantity }} ₽</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-info">
            У вас пока нет заказов. <a href="{{ route('home') }}">Перейти в каталог</a>
        </div>
    @endif
</div>
@endsection