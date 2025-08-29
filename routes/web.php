<?php
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'index'])->name('produk');
Route::get('/produk_detail/{id}',[ProdukController::class, 'detail'])->name('produk_detail');