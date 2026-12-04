<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;




require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::redirect('/', '/expenses')->name('home');

Route::get('/expenses', function () {
    return Inertia::render('ExpenseTracker');
})->name('expenses');
