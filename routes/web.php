<?php

use Illuminate\Support\Facades\Route;


// Página inicial (Dashboard)
Route::get('/home', function () {
    return view('home');
});

// Produtos
use App\Http\Controllers\ProductController;

Route::get('/produtos', [ProductController::class, 'produtos'])->name('produtos');
Route::get('/produtos/create', [ProductController::class, 'create'])->name('produtos.create');
Route::post('/produtos', [ProductController::class, 'store'])->name('produtos.store');


// Estoque
Route::get('/estoque', function () {
    return view('estoque');
});

// Vendas
Route::get('/vendas', function () {
    return view('vendas');
});

// Relatórios
Route::get('/relatorios', function () {
    return view('relatorios');
});

// Perfil do usuário
Route::get('/usuario', function () {
    return view('usuario');
});