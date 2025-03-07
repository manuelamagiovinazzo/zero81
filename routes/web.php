<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MenusController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WhereToFindUsController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ReservationAdminController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\LoyaltyController;
use App\Models\Category;
use App\Models\Menus;

Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard')->middleware('auth');
Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::put('orders/{id}', [OrderController::class, 'update'])->name('orders.update');

// =========================
// ROTTE PUBBLICHE (ACCESSIBILI SENZA LOGIN)
// =========================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/order', function () {
    return view('order');
});

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::get('/where-to-find-us', [WhereToFindUsController::class, 'index'])->name('where.to.find.us');

// =========================
// ROTTE PER IL CARRELLO E CHECKOUT
// =========================
Route::post('/cart/add/{pizzaId}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.index');
Route::get('/cart/remove/{menuId}', [CartController::class, 'removeFromCart'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/confirm', [CheckoutController::class, 'confirmOrder'])->name('checkout.confirm');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/checkout/update-user-info', [CheckoutController::class, 'updateUserInfo'])->name('checkout.updateUserInfo');

// =========================
// ROTTE PER PRENOTAZIONI
// =========================
Route::get('/prenotazione', [ReservationController::class, 'index'])->name('reservations.create');
Route::post('/prenotazione', [ReservationController::class, 'store'])->name('reservations.store');

// =========================
// AUTENTICAZIONE UTENTI NORMALI
// =========================
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// =========================
// AUTENTICAZIONE ADMIN
// =========================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // metodo POST per logout

// =========================
// REDIRECT POST LOGIN
// =========================
Route::get('/redirect-after-login', function () {
    return Auth::user()->is_admin ? redirect()->route('admin.dashboard') : redirect()->route('user.dashboard');
})->name('redirect-after-login');

// =========================
// ROTTE ADMIN (Protette con Middleware)
// =========================
Route::middleware(['auth'])->group(function () {
    // Registrazione del middleware 'admin' direttamente nella rotta
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('admin');
    
    // Prenotazioni admin
    Route::get('/admin/reservations', [ReservationAdminController::class, 'index'])->name('admin.reservations.index');

    // Ordini admin
    Route::get('/admin/orders', [OrderAdminController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [OrderAdminController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/update-status', [OrderAdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('/admin/orders/{id}', [OrderAdminController::class, 'destroy'])->name('admin.orders.destroy');

    // =========================
    // ROTTE PER ORDINI IN CORSO
    // =========================
    Route::get('/admin/dashboard/in-progress', [OrderAdminController::class, 'getTodayOrders'])->name('admin.orders.in_progress')->middleware('auth');
    Route::post('/admin/orders/{id}/complete', [OrderAdminController::class, 'completeOrder'])->name('admin.orders.complete')->middleware('auth');

    Route::get('/admin/orders/search', [OrderAdminController::class, 'search'])->name('admin.orders.search')->middleware('auth', 'admin');
});

// Rotta per la dashboard admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

// Rotta per la dashboard utente
Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
});

Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::get('/loyalty-card', [LoyaltyController::class, 'show'])->name('loyalty.card');

// =========================
// ROTTE PROTETTE (ACCESSIBILI SOLO CON LOGIN)
// =========================
Route::middleware(['auth'])->group(function () {
    Route::get('/menus', [MenusController::class, 'index'])->name('menus.index');
    Route::get('/menus/search', [MenusController::class, 'search'])->name('menus.search'); // Rotta AJAX per la ricerca
    Route::get('/orders/edit/{id}', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/update/{id}', [OrderController::class, 'update'])->name('orders.update');
});

//barra di ricerca
Route::get('/admin/orders/search', [OrderAdminController::class, 'search'])->name('admin.orders.search')->middleware('auth', 'admin');

Route::middleware(['auth'])->group(function () {
    Route::put('/orders/update/{id}', [OrderController::class, 'update'])->name('orders.update');
});
