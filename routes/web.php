<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/notes', function () {
    return response()->json([
        ['id' => 1, 'title' => 'Первая'],
        ['id' => 2, 'title' => 'Вторая'],
    ]);
})->middleware('role');
