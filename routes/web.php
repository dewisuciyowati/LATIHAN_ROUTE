<?php

use Illuminate\Support\Facades\Route;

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




use App\Http\Controllers\TiketController;

Route::get('/', function () {
    return redirect('/tiket');
});

Route::get('/tiket', [TiketController::class, 'index']);
Route::get('/tiket/{tempat}/{harga}', [TiketController::class, 'show']);
Route::get('/profil/{nama}/{nim?}/{prodi?}', function($nama, $nim = null, $prodi = null) {
    return view('profil', compact('nama', 'nim', 'prodi'));
});
