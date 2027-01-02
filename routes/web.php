<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DiaryController;
use Illuminate\Support\Facades\Route;

// トップは日記一覧とする
Route::redirect('/', '/diaries');

// 未ログイン
Route::middleware('guest')->group(function () {
    // ログイン認証
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    // ユーザー登録
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// ログイン済み
Route::middleware('auth')->group(function () {
    // ログアウト
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    // 日記
    Route::get('/diaries', [DiaryController::class, 'index'])->name('diaries.index');
    Route::post('/diaries', [DiaryController::class, 'store'])->name('diaries.store');
    Route::get('/diaries/create', [DiaryController::class, 'create'])->name('diaries.create');
    Route::get('/diaries/{diary}/edit', [DiaryController::class, 'edit'])->can('update', 'diary')->name('diaries.edit');
    Route::put('/diaries/{diary}', [DiaryController::class, 'update'])->can('update', 'diary')->name('diaries.update');
});
