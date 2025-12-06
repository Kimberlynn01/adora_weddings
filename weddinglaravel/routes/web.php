<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriveController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\URLController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\FolderController as ApiFolderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('layout.welcome');
});


// Guest

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login/store', [AuthController::class, 'store'])->name('login.post');

});


// Middleware

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Manage

    Route::prefix('manage')->name('manage.')->group(function () {

        // Folder
        Route::prefix('folder')->name('folder.')->group(function () {
            Route::get('/', [FolderController::class, 'index'])->name('index');
            Route::get('/data', [ApiFolderController::class, 'data'])->name('data');
            Route::get('/create', [FolderController::class, 'create'])->name('create');
            Route::post('/store', [FolderController::class, 'store'])->name('store');
            Route::put('/{folder}', [FolderController::class, 'update'])->name('update');
            Route::delete('/destroy/{folder}', [FolderController::class, 'destroy'])->name('destroy');
        });

        // Foto
        Route::prefix('photo')->name('photo.')->group(function () {
            Route::get('/', [PhotoController::class, 'index'])->name('index');
        });

        // URL Manage
        Route::prefix('url')->name('url.')->group(function() {
            Route::get('/', [URLController::class, 'index'])->name('index');
        });


    });
});

