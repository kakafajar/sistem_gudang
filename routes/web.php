<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Products;
use App\Livewire\Dashboard;

Route::get('/', Products::class);
Route::get('/products', Products::class)->name('products');
Route::get('/dashboard', Dashboard::class)->name('dashboard');


