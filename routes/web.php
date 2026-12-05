<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RfqController;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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
Route::get('/admin/inquiries/{inquiry}/boq', function (Inquiry $inquiry) {
    abort_unless($inquiry->file_path && Storage::disk('local')->exists($inquiry->file_path), 404);

    return Storage::disk('local')->download($inquiry->file_path, $inquiry->file_name);
})->middleware('auth')->name('admin.inquiries.boq');
Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('calculator.index');
Route::post('/kalkulator/hitung', [CalculatorController::class, 'calculate'])->middleware('throttle:60,1')->name('calculator.calculate');
Route::post('/kalkulator/keranjang', [CartController::class, 'addCalculation'])->name('calculator.cart');
Route::get('/kalkulator/pdf', [CalculatorController::class, 'pdf'])->name('calculator.pdf');
Route::get('/layanan', PageController::class)->name('services');
