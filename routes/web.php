<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/a', function () {
    return view('a');
})->name('a');

Route::get('/b', function () {
    return view('b');
})->name('b');

Route::get('/a-and-b', function () {
    return view('a-and-b');
})->name('a-and-b');
