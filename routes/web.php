<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ========== ROTAS PÚBLICAS ==========
Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/api/imoveis', [SiteController::class, 'getImoveis']);
Route::get('/api/imovel/{id}', [SiteController::class, 'imovelDetalhe']);

// ========== ROTAS DE AUTENTICAÇÃO ==========
Auth::routes();

// ========== REDIRECIONAR LOGOUT PARA LOGIN ==========
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');

// ========== REDIRECIONAR APÓS LOGIN ==========
Route::get('/home', function () {
    return redirect('/admin');
})->name('home');

// ========== ROTAS DO ADMIN ==========
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/imoveis', [AdminController::class, 'getImoveis']);
    Route::post('/imovel', [AdminController::class, 'saveImovel']);
    Route::put('/imovel/{id}', [AdminController::class, 'updateImovel']);
    Route::delete('/imovel/{id}', [AdminController::class, 'deleteImovel']);
    Route::post('/imovel/{id}/toggle', [AdminController::class, 'toggleStatus']);
    Route::get('/bairros', [AdminController::class, 'getBairros']);
    Route::post('/bairro', [AdminController::class, 'saveBairro']);
    Route::delete('/bairro/{id}', [AdminController::class, 'deleteBairro']);
});