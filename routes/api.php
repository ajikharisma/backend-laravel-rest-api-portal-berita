<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kita mendefinisikan route untuk REST API portal berita.
| Termasuk register/login, news CRUD, dan komentar.
|
*/

// Auth routes (tidak perlu token)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Protected routes (harus login dengan token Passport)
Route::middleware('auth:api')->group(function () {

    // Mengambil data user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD berita
    Route::apiResource('news', NewsController::class);

    // Menambahkan komentar pada berita
    Route::post('comments', [CommentController::class, 'store']);
});
