<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pagecontroller;


Route::get('/', function () {
    return view('welcome');
});




Route::get('/home', [Pagecontroller::class,'home'])->name('home');

Route::get('/about', [Pagecontroller::class,'about'])->name('about');

Route::get('/contact', [Pagecontroller::class,'contact'])->name('contact');

Route::get('/login', [Pagecontroller::class,'login'])->name('login');



