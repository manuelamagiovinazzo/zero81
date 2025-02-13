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

// =========================
// ROTTE PUBBLICHE (ACCESSIBILI SENZA LOGIN)
// =========================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/menus', [MenusController::class, 'index'])->name('menus.index');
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
    return Auth::user()->is_admin ? redirect()->route('admin.dashboard') : redirect()->route('home');
})->name('redirect-after-login');

// =========================
// ROTTE ADMIN (Protette con Middleware)
// =========================
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Prenotazioni admin
    Route::get('/admin/reservations', [ReservationAdminController::class, 'index'])->name('admin.reservations.index');

    // Ordini admin
    Route::get('/admin/orders', [OrderAdminController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [OrderAdminController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/update-status', [OrderAdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('/admin/orders/{id}', [OrderAdminController::class, 'destroy'])->name('admin.orders.destroy');
});
