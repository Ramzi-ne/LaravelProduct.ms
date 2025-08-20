<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

 Route::get('/', function () {
    return view('welcome');
});

Route::get('create', [ProductController::class, 'create'])->name ('create');
Route::get('edit{id}', [ProductController::class, 'edit'])->name ('edit');
Route::get('show{id}', [ProductController::class, 'show'])->name ('show');


Route::get('products',[ProductController::class,'index']) ->middleware(['auth'])->name('products.index');




Route::get('/products', [ProductController::class, 'edit'])->name('products.edit');
Route::patch('/products', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products', [ProductController::class, 'destroy'])->name('products.destroy');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('products', ProductController::class)
    ->middleware(['auth', 'verified']);



require __DIR__.'/auth.php';

// Route::resource('products',ProductController::class);

// Route::post('/products', [ProductController::class, 'store'])->name('products.store');