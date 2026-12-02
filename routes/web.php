<?php

use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\ProdutoController as AdminProdutoController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SugestaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', fn () => redirect()->route('home'))->middleware('auth')->name('dashboard');
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])->name('produtos.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
Route::post('/carrinho/adicionar/{produto}', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');
Route::patch('/carrinho/{produto}', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');
Route::delete('/carrinho/{produto}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

Route::middleware(['auth', 'cliente'])->group(function () {
    Route::get('/checkout', [CarrinhoController::class, 'checkout'])->name('carrinho.checkout');
    Route::post('/checkout', [CarrinhoController::class, 'finalizar'])->name('carrinho.finalizar');
    Route::get('/minhas-compras', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/minhas-compras/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/sugestoes/criar', [SugestaoController::class, 'create'])->name('sugestoes.create');
    Route::post('/sugestoes', [SugestaoController::class, 'store'])->name('sugestoes.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categorias', AdminCategoriaController::class)->except(['show']);
    Route::resource('produtos', AdminProdutoController::class)->except(['show']);
});

require __DIR__.'/auth.php';
