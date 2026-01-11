<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Здесь регистрируются веб-маршруты вашего приложения.
|
*/

// Главная страница - список книг
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/home', [BookController::class, 'index']);

// Маршруты аутентификации (вход, регистрация, сброс пароля)
Auth::routes();

// --- АДМИН ПАНЕЛЬ (Доступно только администраторам) ---
// Этот блок должен идти ПЕРЕД Route::resource('books'), чтобы перехватить управление
Route::middleware(['auth', 'is_admin'])->group(function () {
    
    // Страница статистики (Работа с коллекциями) - НОВОЕ
    Route::get('/admin/stats', [BookController::class, 'statistics'])->name('admin.stats');

    // Создание и сохранение книг
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
});

// Ресурс книг (просмотр, список и т.д.)
Route::resource('books', BookController::class);

// --- КОРЗИНА (Доступна всем) ---
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::get('add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::delete('remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');

// --- ЗАЩИЩЕННЫЕ МАРШРУТЫ (Только для авторизованных пользователей) ---
Route::middleware(['auth'])->group(function () {
    // Оформление заказа
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
    
    // Мои заказы
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');

    // Отправка отзыва к книге
    Route::post('books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});