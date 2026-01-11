<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class CartController extends Controller
{
    // Страница корзины
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    // Добавление товара
    public function addToCart($id)
    {
        $book = Book::findOrFail($id);
        $cart = session()->get('cart', []);

        // Если книга уже в корзине — увеличиваем количество
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Если нет — добавляем
            $cart[$id] = [
                "name" => $book->title,
                "quantity" => 1,
                "price" => $book->price,
                "image" => $book->cover_image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Книга добавлена в корзину!');
    }

    // Удаление товара
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Товар удален');
        }
        return redirect()->back();
    }
}