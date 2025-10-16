<?php

use App\Livewire\CreateProduct;
use App\Livewire\Homepage;
use App\Livewire\ProductList;
use App\Livewire\ShowProduct;
use App\Livewire\UpdateProduct;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', ShowProduct::class);
Route::get('/create-product', CreateProduct::class);
Route::get('/update-product/{product}', UpdateProduct::class);
