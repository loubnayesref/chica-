<?php
use App\Helpers\ProductData;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;

Route::get('/', function () {
   $categories = [
        'Pants' => ProductData::getProductsByCategory('pants'),
        'Tops' => ProductData::getProductsByCategory('tops'),
        'Dresses' => ProductData::getProductsByCategory('dresses'),
    ];
    return view('welcome', compact('categories'));
})->name('home');

Route::get('/category/{category}', function ($category) {
    $products = ProductData::getProductsByCategory($category);
    return view('category', compact('products', 'category'));
})->name('category.show');

Route::get('/product/{id}', function ($id) {
    $product = ProductData::getProductById($id);
    abort_if(!$product, 404);
    return view('ProductDetails', compact('product'));
})->name('product.show');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart',[CartController::class, 'show'])->name('cart');
Route::delete('/cart/remove/{id}',[CartController::class,'remove'])->name('cart.remove');
