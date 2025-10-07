<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Division;

Route::get('/', function () {
    return view('home');
});

Route::get('divisions', [Division::class, 'index']);
Route::get('divisions/create', [Division::class, 'create']);
