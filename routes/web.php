<?php

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterTutorialController;
use App\Http\Controllers\DetailTutorialController;
use App\Http\Controllers\PresentationController;

// Rute Publik (Login)
Route::get('/', function () {
    if (Session::has('api_token')) {
        return redirect()->route('master.index');
    }
    return app(\App\Http\Controllers\AuthController::class)->showLogin();
})->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Halaman Presentasi (Slug)
Route::get('/presentation/{slug}', [PresentationController::class, 'show'])->name('presentation.show');

// API Internal untuk Auto-Refresh
Route::get('/api/check-updates/{slug}', [PresentationController::class, 'checkUpdates']);

// Rute Admin (Dijaga ketat oleh Satpam 'auth.api')
Route::middleware('auth.api')->prefix('admin')->group(function () {
    
    // Rute CRUD Master Tutorial
    Route::resource('master', MasterTutorialController::class);
    
    // Rute CRUD Detail Tutorial
    Route::resource('master.detail', DetailTutorialController::class)->shallow();

    // Rute tambahan untuk Update Form dan Delete Detail
    Route::put('/detail/{detail}/form', [DetailTutorialController::class, 'updateForm'])->name('detail.updateForm');
    Route::delete('/detail/{detail}', [DetailTutorialController::class, 'destroy'])->name('detail.destroy');
});