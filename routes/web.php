<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produto/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'As credenciais não coincidem com nossos registros.',
    ])->onlyInput('email');
})->name('login.post');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name'     => 'required',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
    ]);

    Auth::login($user);
    return redirect('/');
})->name('register.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/products/report', [ProductsController::class, 'report'])->name('products.report');
    Route::get('/products/report/pdf', [ProductsController::class, 'reportPdf'])->name('products.reportPdf');
    Route::get('/products/new', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products/new', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/update/{id}', [ProductsController::class, 'edit'])->name('products.edit');
    Route::post('/products/update', [ProductsController::class, 'update'])->name('products.update');
    Route::post('/products/delete/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');

    Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrinho/adicionar/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/carrinho/remover/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/carrinho/atualizar/{id}', [CartController::class, 'update'])->name('cart.update');

    Route::get('/favoritos', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favoritos/adicionar/{id}', [FavoriteController::class, 'add'])->name('favorites.add');
    Route::post('/favoritos/remover/{id}', [FavoriteController::class, 'remove'])->name('favorites.remove');

    Route::get('/enderecos', [AddressController::class, 'index'])->name('addresses.index');
    Route::get('/enderecos/novo', [AddressController::class, 'create'])->name('addresses.create');
    Route::post('/enderecos/novo', [AddressController::class, 'store'])->name('addresses.store');

    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pedidos/finalizar', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/finalizar-compra', [OrderController::class, 'checkout'])->name('orders.checkout');

    Route::get('/pagamento/{orderId}', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/pagamento/{orderId}', [PaymentController::class, 'store'])->name('payment.store');
});