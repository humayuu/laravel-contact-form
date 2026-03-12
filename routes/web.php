<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::post('contact/me', [ContactController::class, 'contactMe'])->name('contact.me');