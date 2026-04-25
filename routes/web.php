<?php

use Illuminate\Support\Facades\Route;
// This imports your ProductController so the routes can find it
use App\Http\Controllers\ProductController;

Route::get('/test-controller', [ProductController::class, 'test']);
// 1. Home Page: This makes the main link (/) go straight to your products
Route::get('/', function () {
    return redirect()->route('products.index');
});

// 2. CRUD Routes: This covers index, create, store, edit, update, and delete
Route::resource('products', ProductController::class);

// 3. DEBUG ROUTE: Visit http://127.0.0.1:8000/test-web to check if routing works
Route::get('/test-web', function () {
    return 'The web.php file is working correctly!';
});