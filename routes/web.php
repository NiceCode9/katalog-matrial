<?php

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', CatalogController::class)->name('catalog.index');
Route::get('/katalog/pricelist', PriceListController::class)->name('pricelist.download');
Route::get('/katalog/{product:slug}', ProductController::class)->name('catalog.show');
Route::get('/kalkulator', CalculatorController::class)->name('calculator.index');
Route::get('/layanan', PageController::class)->name('services');
