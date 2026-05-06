<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


use App\Http\Controllers\RemoteLogController;

Route::get('/logs-remotos', [RemoteLogController::class, 'index'])
    ->name('logs.remotos');
    
Route::get('/logs-remotos-split', [RemoteLogController::class, 'split'])
    ->name('logs.remotos.split');