<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RfqController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', CatalogController::class)->name('catalog.index');
Route::get('/katalog/pricelist', PriceListController::class)->name('pricelist.download');
Route::get('/katalog/{product:slug}', ProductController::class)->name('catalog.show');
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/rfq', [RfqController::class, 'create'])->name('rfq.create');
Route::post('/rfq', [RfqController::class, 'store'])->middleware('throttle:5,1')->name('rfq.store');
Route::get('/rfq/sukses/{inquiry:code}', [RfqController::class, 'success'])->name('rfq.success');
Route::get('/kalkulator', CalculatorController::class)->name('calculator.index');
Route::get('/layanan', PageController::class)->name('services');
