<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Área Pública e CRUD de Mobília de Exterior (tabela products)
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/produtos/create', [ProductController::class, 'create'])->middleware('auth')->name('products.create');
Route::get('/produtos/edit/{id}', [ProductController::class, 'edit'])->middleware('auth')->name('products.edit');
Route::get('/produtos/{id}', [ProductController::class, 'show'])->name('products.show');
Route::post('/produtos/store', [ProductController::class, 'store'])->middleware('auth')->name('products.store');
Route::put('/produtos/update/{id}', [ProductController::class, 'update'])->middleware('auth')->name('products.update');
Route::delete('/produtos/{id}', [ProductController::class, 'destroy'])->middleware('auth')->name('products.destroy');

// Categorias
Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categorias/create', [CategoryController::class, 'create'])->middleware('auth')->name('categories.create');
Route::get('/categorias/edit/{id}', [CategoryController::class, 'edit'])->middleware('auth')->name('categories.edit');
Route::get('/categorias/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categorias/{id}/produtos', [ProductController::class, 'indexByCategory'])->name('categories.products');
Route::post('/categorias/store', [CategoryController::class, 'store'])->middleware('auth')->name('categories.store');
Route::put('/categorias/update/{id}', [CategoryController::class, 'update'])->middleware('auth')->name('categories.update');
Route::delete('/categorias/{id}', [CategoryController::class, 'destroy'])->middleware('auth')->name('categories.destroy');

// Compras (apenas utilizadores autenticados)
Route::get('/compras', [OrderController::class, 'index'])->middleware('auth')->name('orders.index');
Route::post('/compras/store/{p_id}', [OrderController::class, 'store'])->middleware('auth')->name('orders.store');

// Página de Contacto
Route::get('/contacto', function () {
    return view('contact', [
        'destaque' => Product::inRandomOrder()->first(),
    ]);
})->name('contact');

Route::post('/contacto', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'message' => ['required', 'string', 'max:5000'],
    ]);

    return redirect()->route('contact')->with('success', 'Mensagem enviada com sucesso. Entraremos em contacto em breve.');
})->name('contact.send');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Autenticação
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended(route('products.index'));
    }

    return back()->withErrors(['email' => 'Credenciais inválidas.'])->onlyInput('email');
})->middleware('throttle:6,1');

Route::get('/register', fn () => view('auth.register'))->name('register');
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    Auth::login(User::create($data));

    return redirect(route('products.index'));
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect(route('products.index'));
})->middleware('auth')->name('logout');