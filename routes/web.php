<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/', function () {
    return view('home');
});

use App\Http\Controllers\ContactController;

Route::post('/contact/send', [ContactController::class, 'store'])->name('send.contact');


use App\Http\Controllers\Admin\ContactMessageController;

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/messages', [ContactMessageController::class, 'index'])->name('admin.messages.index');
});


