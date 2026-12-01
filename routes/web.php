<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'caritas')->name('home');
Route::view('/seek-assistance', 'seek-assistance')->name('assistance');
Route::view('/partner-with-us', 'partner-with-us')->name('partnership');
Route::view('/partnerships', 'partnerships')->name('partners');
