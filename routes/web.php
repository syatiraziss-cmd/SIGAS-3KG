<?php
use App\Http\Controllers\SellerController as S;
use Illuminate\Support\Facades\Route;

Route::view('/', 'sigas');
Route::get('/sellers', [S::class, 'index']);
Route::get('/me', [S::class, 'me']);
Route::post('/login', [S::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::post('/logout', [S::class, 'logout']);
    Route::post('/sellers/{seller}/deliveries', [S::class, 'deliver']);
    Route::patch('/sellers/{seller}', [S::class, 'update']);
});
