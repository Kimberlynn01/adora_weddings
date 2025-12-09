<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriveController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\URLController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\FolderController as ApiFolderController;
use App\Http\Controllers\API\GalleryController as ApiGalleryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\API\PhotoController as ApiPhotoController;
use App\Http\Controllers\API\URLController as ApiURLController;
use App\Http\Controllers\API\UsersController as ApiUserController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\API\ChatBotController as ApiChatBotController;
use App\Http\Controllers\Client\FolderController as ClientFolderController;
use App\Http\Controllers\Client\PhotoController as ClientPhotoController;
use App\Http\Controllers\Client\QrCodeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConnectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProvidePhotoController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UsersController;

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

// Tampilan Gambar
Route::get('/url/{slug}', [ProvidePhotoController::class, 'index'])->name('provide.photo');


Route::get('/', function () {
    return view('layout.welcome');
});


// Guest

Route::middleware(['guest'])->group(function () {
    // Admin Login
    Route::get('/admin/login', [AuthController::class, 'index'])->name('login');
    Route::post('/admin/login/store', [AuthController::class, 'store'])->name('login.post');

    // Client Login
    Route::get('/login', [ClientController::class, 'login'])->name('client.login');
    Route::get('/register', [ClientController::class, 'registerview'])->name('client.register');
    Route::post('/register/post', [ClientController::class, 'register'])->name('client.register.post');

});

// Middleware Global
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

    // Whatsapp
    Route::prefix('connect')->name('connect.')->group(function() {
        Route::get('/',[ConnectController::class, 'index'])->name('index');
    });

});


// Middleware Admin

Route::middleware(['auth', 'role:admin'])->group(function () {


    // Manage

    Route::prefix('manage')->name('manage.')->group(function () {


        // Management Gallery
        Route::prefix('gallery')->name('gallery.')->group(function () {
            Route::get('/', [GalleryController::class, 'index'])->name('index');
            Route::get('/data', [ApiGalleryController::class, 'data'])->name('data');
            Route::get('/create', [GalleryController::class, 'create'])->name('create');
            Route::post('/store', [GalleryController::class, 'store'])->name('store');
            Route::get('/edit/{gallery}', [GalleryController::class, 'edit'])->name('edit');
            Route::put('/{gallery}', [GalleryController::class, 'update'])->name('update');
            Route::delete('/destroy/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
        });

        // Folder
        Route::prefix('folder')->name('folder.')->group(function () {
            Route::get('/', [FolderController::class, 'index'])->name('index');
            Route::get('/data', [ApiFolderController::class, 'data'])->name('data');
            Route::get('/create', [FolderController::class, 'create'])->name('create');
            Route::post('/store', [FolderController::class, 'store'])->name('store');
            Route::get('/edit/{folder}', [FolderController::class, 'edit'])->name('edit');
            Route::put('/{folder}', [FolderController::class, 'update'])->name('update');
            Route::delete('/destroy/{folder}', [FolderController::class, 'destroy'])->name('destroy');
        });


        // Foto
        Route::prefix('photo')->name('photo.')->group(function () {
            Route::get('/', [PhotoController::class, 'index'])->name('index');
            Route::get('/downloadAll', [PhotoController::class, 'download'])->name('download');
            Route::get('/data', [ApiPhotoController::class, 'data'])->name('data');
            Route::get('/create', [PhotoController::class, 'create'])->name('create');
            Route::post('/store', [PhotoController::class, 'store'])->name('store');
            Route::get('/edit/{photo}', [PhotoController::class, 'edit'])->name('edit');
            Route::put('/{photo}', [PhotoController::class, 'update'])->name('update');
            Route::delete('/destroy/{photo}', [PhotoController::class, 'destroy'])->name('destroy');

        });

        // URL Manage
        Route::prefix('url')->name('url.')->group(function() {
            Route::get('/', [URLController::class, 'index'])->name('index');
            Route::get('/data', [ApiURLController::class, 'data'])->name('data');
            Route::get('/create', [URLController::class, 'create'])->name('create');
            Route::post('/store', [URLController::class, 'store'])->name('store');
            Route::delete('/destroy/{url}', [URLController::class, 'destroy'])->name('destroy');
        });


        // Users Manage
        Route::prefix('users')->name('users.')->group(function() {
            Route::get('/', [UsersController::class, 'index'])->name('index');
            Route::get('/create', [UsersController::class, 'create'])->name('create');
            Route::get('/data', [ApiUserController::class, 'data'])->name('data');
            Route::post('/store', [UsersController::class, 'store'])->name('store');
            Route::get('/edit/{user}', [UsersController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UsersController::class, 'update'])->name('update');
            Route::delete('/destroy/{user}', [UsersController::class, 'destroy'])->name('destroy');
            Route::put('/{user}/restore', [UsersController::class, 'restore'])->name('restore');
        });

        // Roles Manage
        Route::prefix('roles')->name('roles.')->group(function() {
            Route::get('/', [RolePermissionController::class, 'index'])->name('index');
            Route::get('/management', [RolePermissionController::class, 'managementIndex'])->name('group.edit');
            Route::get('/assignment', [RolePermissionController::class, 'assignmentIndex'])->name('assign.edit');
            Route::post('/group', [RolePermissionController::class, 'group'])->name('group');
            Route::delete('/group/{role_group}', [RolePermissionController::class, 'destroyGroup'])->name('group.destroy');
            Route::post('/permission', [RolePermissionController::class, 'permission'])->name('permission');
            Route::delete('/permission/{permission}', [RolePermissionController::class, 'destroyPermission'])->name('permission.destroy');
            Route::put('/assign', [RolePermissionController::class, 'assign'])->name('assign');
        });

        // Chat Bot Manage
        Route::prefix('chatbot')->name('chatbot.')->group(function() {
            Route::get('/', [ChatBotController::class, 'index'])->name('index');
            Route::get('/data', [ApiChatBotController::class, 'data'])->name('data');
            Route::get('/create', [ChatBotController::class, 'create'])->name('create');
            Route::post('/store', [ChatBotController::class, 'store'])->name('store');
            Route::get('/edit/{chatbot}', [ChatBotController::class, 'edit'])->name('edit');
            Route::put('/{chatbot}', [ChatBotController::class, 'update'])->name('update');
            Route::delete('/destroy/{chatbot}', [ChatBotController::class, 'destroy'])->name('destroy');
            Route::put('/{chatbot}/restore', [ChatBotController::class, 'restore'])->name('restore');
        });


    });
});





// Middleware Client

Route::middleware(['auth' , 'role:client'])->group(function () {

    // Create Foto
    Route::prefix('/photo')->name('photo.')->group(function () {
        Route::get('/', [ClientPhotoController::class, 'index'])->name("index");
        Route::get('/create', [ClientPhotoController::class, 'create'])->name("create");
        Route::post('/store', [ClientPhotoController::class, 'store'])->name("store");
        Route::get('/edit/{photo}', [ClientPhotoController::class, 'edit'])->name("edit");
        Route::put('/{photo}', [ClientPhotoController::class, 'update'])->name("update");
        Route::delete('/destroy/{photo}', [ClientPhotoController::class, 'destroy'])->name("destroy");
    });

    // Manage QR Code
    Route::prefix('/qrcode')->name('qrcode.')->group(function () {
        Route::get('/', [QrCodeController::class, 'index'])->name("index");
        Route::get('/data', [QrCodeController::class, 'data'])->name("data");
        Route::get('/create', [QrCodeController::class, 'create'])->name("create");
        Route::post('/store', [QrCodeController::class, 'store'])->name("store");
        Route::get('/edit/{photo}', [QrCodeController::class, 'edit'])->name("edit");
        Route::put('/{photo}', [QrCodeController::class, 'update'])->name("update");
        Route::delete('/destroy/{photo}', [QrCodeController::class, 'destroy'])->name("destroy");
    });

    // Manage Folder
    Route::prefix('/folder/client')->name('folder.client.')->group(function () {
        Route::get('/', [ClientFolderController::class, 'index'])->name("index");
        Route::get('/data', [ClientFolderController::class, 'data'])->name("data");
        Route::get('/create', [ClientFolderController::class, 'create'])->name("create");
        Route::post('/store', [ClientFolderController::class, 'store'])->name("store");
        Route::get('/edit/{photo}', [ClientFolderController::class, 'edit'])->name("edit");
        Route::put('/{photo}', [ClientFolderController::class, 'update'])->name("update");
        Route::delete('/destroy/{photo}', [ClientFolderController::class, 'destroy'])->name("destroy");
    });


    // Manage Folder
    Route::prefix('/folder/client')->name('folder.client.')->group(function () {
        Route::get('/', [ClientFolderController::class, 'index'])->name("index");
        Route::get('/data', [ClientFolderController::class, 'data'])->name("data");
        Route::get('/create', [ClientFolderController::class, 'create'])->name("create");
        Route::post('/store', [ClientFolderController::class, 'store'])->name("store");
        Route::get('/edit/{photo}', [ClientFolderController::class, 'edit'])->name("edit");
        Route::put('/{photo}', [ClientFolderController::class, 'update'])->name("update");
        Route::delete('/destroy/{photo}', [ClientFolderController::class, 'destroy'])->name("destroy");
    });
});
