<?php

use App\Http\Controllers\FileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/download/{filename}', [FileController::class, 'download'])->name('download');


require __DIR__.'/auth.php';
