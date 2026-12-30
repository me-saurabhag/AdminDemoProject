<?php

use Illuminate\\Support\\Facades\\Route;

Route::redirect('/', '/playground');

Route::get('/playground', function () {
    return view('playground.index', [
        'catalog' => config('playground.components', []),
        'dialogs' => config('playground.documentation.dialogs', []),
    ]);
})->name('playground.index');

Route::get('/playground/components/{slug}', function (string $slug) {
    $component = config("playground.components.{$slug}");
    abort_unless($component, 404);

    return view('playground.show', [
        'component' => $component,
        'slug' => $slug,
    ]);
})->name('playground.components.show');

Route::get('/playground/dialogs/{slug}', function (string $slug) {
    $dialog = config("playground.documentation.dialogs.{$slug}");
    abort_unless($dialog, 404);

    return view('playground.dialog', [
        'dialog' => $dialog,
        'slug' => $slug,
    ]);
})->name('playground.dialogs.show');
