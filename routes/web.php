<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/about-anowara', [PublicSiteController::class, 'about'])->name('about');
Route::get('/art-therapy', [PublicSiteController::class, 'artTherapy'])->name('art-therapy');
Route::get('/neurodiversity', [PublicSiteController::class, 'neurodiversity'])->name('neurodiversity');
Route::get('/my-art', [PublicSiteController::class, 'myArt'])->name('my-art');
Route::get('/resources', [PublicSiteController::class, 'resources'])->name('resources');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
