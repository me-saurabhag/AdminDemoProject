<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/playground');

Route::get('/playground', function () {
    return view('playground.index', [
        'catalog' => config('playground.components'),
    ]);
})->name('playground.index');

Route::get('/playground/components/{slug}', function (string $slug) {
    $componentData = config("playground.components.{$slug}");

    abort_unless($componentData, 404);

    return view('playground.show', [
        'componentData' => $componentData,
        'slug' => $slug,
    ]);
})->name('playground.components.show');
