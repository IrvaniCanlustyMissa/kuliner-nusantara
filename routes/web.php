<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KulinerController;


// ==============================
// HALAMAN PENGUNJUNG
// ==============================


// Home website kuliner
Route::get('/', [
    KulinerController::class,
    'home'
]);


// Detail informasi kuliner
Route::get('/detail/{kuliner}', [
    KulinerController::class,
    'detail'
]);






// ==============================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==============================


Route::middleware('auth')->group(function(){



    // Dashboard admin

    Route::get('/admin', [
        KulinerController::class,
        'index'
    ]);




    // Form tambah kuliner

    Route::get('/admin/create', [
        KulinerController::class,
        'create'
    ]);




    // Simpan data kuliner

    Route::post('/admin', [
        KulinerController::class,
        'store'
    ]);




    // Form edit kuliner

    Route::get('/admin/{kuliner}/edit', [
        KulinerController::class,
        'edit'
    ]);




    // Update kuliner

    Route::put('/admin/{kuliner}', [
        KulinerController::class,
        'update'
    ]);




    // Hapus kuliner

    Route::delete('/admin/{kuliner}', [
        KulinerController::class,
        'destroy'
    ]);



});





// ==============================
// ROUTE LOGIN BREEZE
// ==============================


require __DIR__.'/auth.php';
