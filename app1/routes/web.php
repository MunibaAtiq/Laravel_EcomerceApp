<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/aboutus',function(){
    return view('Frontend.about');
});
// Route::get('/contact-us',function(){
//     return view('Frontend.contact');
// });

Route::get('/contactus',[ContactController::class,'showform']);
Route::post('/contactus',[ContactController::class,'store'])->name('conatct.store');
Route::get('/viewContactDetail',[ContactController::class,'index'])->name('conatct.details');

Route::get('/adminDashboard',[HomeController::class,'adminpanel'])->name('admindashboard')->middleware(['auth','admin']);



// Route::get('/homePage',function (){
//     return view('home');
// });

Route::get('/home',[HomeController::class,'index']);
// Route::get('/home',[HomeController::class,'index'])->name('home.index');

//fetch all users
Route::get('/admin/users',[HomeController::class,'viewAllUsers'])->name('admin.users')->middleware(['auth','admin']);
Route::post('/admin/users{id}/update-role',[HomeController::class,'updateRole'])->name('admin.updateRole')->middleware(['auth','admin']);

//Category route
Route::resource('categories', CategoryController::class)->middleware(['auth','admin']);
Route::resource('products', ProductController::class)->middleware(['auth','admin']);