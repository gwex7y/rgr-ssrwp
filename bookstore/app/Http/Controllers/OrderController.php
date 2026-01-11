<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Оформление заказа (сохранение в БД)
    public function store()
    {
        $cart = session()->get('cart');

        // 1. Проверка: пуста ли корзина
        if (!$cart) {
            return redirect()->back()->with('error', 'Корзина пуста!');
        }

        // 2. Считаем общую сумму
        $total = 0;
        foreach ($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 3. Создаем сам заказ
        $order = Order::create([
            'user_id' => Auth::id(), // ID текущего пользователя
            'total_price' => $total,
            'status' => 'new'
        ]);

        // 4. Переносим товары из сессии в таблицу order_items
        foreach ($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price']
            ]);
        }

        // 5. Очищаем корзину
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Заказ успешно оформлен!');
    }

    // Просмотр списка своих заказов
    public function index()
    {
        // Получаем заказы текущего пользователя вместе с товарами
        $orders = Order::where('user_id', Auth::id())
                       ->with('items.book') // Подгружаем связи
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('orders.index', compact('orders'));
    }
}