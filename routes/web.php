<?php

use App\Http\Controllers\ExperiencesController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/explore', 'pages.explore')->name('explore');
Route::view('/packages', 'pages.packages')->name('packages');
Route::get('/experiences', [ExperiencesController::class, 'index'])->name('experiences');
Route::view('/about', 'pages.about')->name('about');
Route::view('/journal', 'pages.journal')->name('journal');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/plan', 'pages.plan')->name('plan');
