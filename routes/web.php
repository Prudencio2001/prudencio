<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mastered', function () {
    return view('dashboard');
});

Route::get('/master', function () {
    return view('dashboard.master');
});

Route::get('/articles/index', [ArticleController::class, 'index']);
