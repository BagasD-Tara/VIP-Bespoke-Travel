<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;

/*
|--------------------------------------------------------------------------
| API Routes - VIP Bespoke Travel & Concierge Platform
| Pertemuan 10: Task 03 - Build RESTful Program API
| Pertemuan 11: Task 01 - Implement JWT Login (POST /api/login)
|               Task 02 - Protect Program API dengan JWT Middleware
|--------------------------------------------------------------------------
|
| Endpoint Publik:
| - POST   /api/login           -> Autentikasi email & password, terbitkan JWT Bearer Token
|
| Endpoint Terproteksi (Wajib Header: Authorization: Bearer <token>):
| - GET    /api/me              -> Mengambil profil pengguna yang sedang login
| - GET    /api/programs        -> Mengambil semua data program ekspedisi
| - POST   /api/programs        -> Membuat data program baru (Validasi: nama max:100, deskripsi)
| - GET    /api/programs/{id}   -> Mengambil detail program berdasarkan ID
| - PUT    /api/programs/{id}   -> Mengubah data program ekspedisi
| - DELETE /api/programs/{id}   -> Menghapus data program ekspedisi
|
*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('jwt.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('programs', ProgramController::class);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
