<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/playground', function () {
    return view('playground.index', [
        'catalog' => config('playground.components', []),
        'dialogs' => config('playground.documentation.dialogs', []),
    ]);
})->name('playground.index');

Route::get('/playground/components/{slug}', function (string $slug) {
    $componentData = config("playground.components.{$slug}");
    abort_unless($componentData, 404);

    $page = max(1, (int) request()->query('page', 1));
    $sampleRecords = collect(range(1, 42))->map(fn (int $number) => [
        'id' => $number,
        'label' => 'Sample record ' . $number,
    ]);
    $paginator = new LengthAwarePaginator(
        $sampleRecords->forPage($page, 5)->values(),
        $sampleRecords->count(),
        5,
        $page,
        ['path' => route('playground.components.show', ['slug' => $slug]), 'query' => request()->query()]
    );

    return view('playground.show', [
        'componentData' => $componentData,
        'slug' => $slug,
        'paginator' => $paginator,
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
