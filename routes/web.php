<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{CatalogController, AuthController, ApplicationController, AdminController};
Route::get('/', [CatalogController::class,'home'])->name('home');
Route::get('/SearchHub-Horizon.html', [CatalogController::class,'home'])->name('horizon');
Route::get('/classic', [CatalogController::class,'classic'])->name('classic.home');
Route::get('/items', [CatalogController::class,'index'])->name('items.index');
Route::get('/items/{item}', [CatalogController::class,'show'])->name('items.show');
Route::view('/resources','resources')->name('resources');
Route::middleware('guest')->group(function(){
 Route::view('/login','auth.login')->name('login');
 Route::post('/login',[AuthController::class,'login'])->middleware('throttle:10,1');
 Route::view('/register','auth.register')->name('register');
 Route::post('/register',[AuthController::class,'register'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/account',[ApplicationController::class,'index'])->name('account');
 Route::post('/items/{item}/apply',[ApplicationController::class,'store'])->name('apply');
 Route::delete('/applications/{application}',[ApplicationController::class,'destroy'])->name('applications.cancel');
 Route::prefix('admin')->name('admin.')->middleware('can:admin')->group(function(){
  Route::get('/',[AdminController::class,'dashboard'])->name('dashboard');
  Route::get('/statistics',[AdminController::class,'statistics'])->name('statistics');
  Route::get('/users',[AdminController::class,'users'])->name('users');
  Route::get('/items/{item}/applications',[AdminController::class,'applications'])->name('items.applications');
  Route::resource('items',AdminController::class);
 });
});
