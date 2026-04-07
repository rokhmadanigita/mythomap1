<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/api/stories', [StoryController::class, 'apiIndex']);

Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::resource('stories', StoryController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::get('/stories/{story}', [StoryController::class, 'show'])->name('stories.show');

Route::view('/about', 'about')->name('about');
