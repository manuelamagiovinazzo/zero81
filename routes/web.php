<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenusController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WhereToFindUsController;
use App\Models\Menus;


Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders')->middleware('auth');
// Home route (pagina principale) - accessibile senza login
Route::get('/', function () {
    return view('welcome'); // Home page visibile senza login
});

// Rotte per il menu - accessibili senza login
Route::get('/menus', [MenusController::class, 'index'])->name('menus.index');

// Rotte per l'ordine - accessibili senza login
Route::get('/order', function () {
    return view('order'); // Pagina per ordinare, accessibile senza login
});
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

// **Rotte per l'area admin - generalmente richiede login**
// Mostra il form di login quando accedi con GET
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');

// Gestisce il login quando invii il form con POST
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.post');

// Gestisce il logout con POST
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');



// Rotte di autenticazione, incluse login, registrazione, etc.
Auth::routes(); // Questa linea include tutte le rotte di autenticazione predefinite (login, register, etc.)

// Rotta di home (solitamente visibile solo per utenti autenticati)
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth'); // Solo per utenti autenticati

// Rotte per il carrello
Route::post('/cart/add/{pizzaId}', [CartController::class, 'addToCart'])->name('cart.add'); // Modificato a POST
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.index');

// Rotte per il checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/confirm', [CheckoutController::class, 'confirmOrder'])->name('checkout.confirm');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

// Rotta per rimuovere una pizza dal carrello
Route::get('/cart/remove/{menuId}', [CartController::class, 'removeFromCart'])->name('cart.remove');

// **Nuove rotte per Contatti e Dove Trovarci**
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts'); // Pagina per i contatti
Route::get('/where-to-find-us', [WhereToFindUsController::class, 'index'])->name('where.to.find.us'); // Pagina per dove trovarci
