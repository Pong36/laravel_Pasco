<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
});

Route::get('/', function () {
    return view('Shop');
});

Route::get('/', function () {
    return view('Cart');
});