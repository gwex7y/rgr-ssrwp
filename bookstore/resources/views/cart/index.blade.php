@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Ваша корзина</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-hover table-bordered bg-white">
            <thead class="table-light">
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach(session('cart') as $id => $details)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <!-- Заглушка картинки -->
                                <div style="width: 50px; height: 75px; background: #eee; margin-right: 10px;"></div>
                                {{ $details['name'] }}
                            </div>
                        </td>
                        <td>{{ $details['price'] }} ₽</td>
                        <td>
                            <input type="number" value="{{ $details['quantity'] }}" class="form-control" style="width: 70px" readonly>
                        </td>
                        <td>{{ $details['price'] * $details['quantity'] }} ₽</td>
                        <td>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end">
                        <h3>Итого: {{ $total }} ₽</h3>
                        <a href="{{ route('home') }}" class="btn btn-warning"> Продолжить покупки</a>
                        <!-- Кнопку оформления сделаем позже -->
                        @auth
    <!-- Если пользователь вошел -> Кнопка оформления -->
    <form action="{{ route('orders.store') }}" method="POST" style="display:inline;">
        @csrf
        <button class="btn btn-success">Оформить заказ</button>
    </form>
@else
    <!-- Если гость -> Кнопка на логин -->
    <a href="{{ route('login') }}" class="btn btn-secondary">
        Войдите, чтобы оформить заказ
    </a>
@endauth
                    </td>
                </tr>
            </tfoot>
        </table>
    @else
        <div class="alert alert-info">
            Ваша корзина пуста. <a href="{{ route('home') }}">Перейти к покупкам</a>
        </div>
    @endif
</div>
@endsection
<li class="nav-item">
    <a class="nav-link" href="{{ route('cart.index') }}">
        🛒 Корзина 
        <span class="badge bg-danger">
            {{ count((array) session('cart')) }}
        </span>
    </a>
</li>