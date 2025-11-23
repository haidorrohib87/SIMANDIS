<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\PimpinanController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {

    if (Auth::user()->role == 'admin'){
        return redirect()->route('admin.users.index');
    }

    if (Auth::user()->role == 'petugas'){
        return redirect()->route('arsip.index');
    }

    if (Auth::user()->role == 'pimpinan'){
        return redirect()->route('laporan.index');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// PIMPINAN Read-Only
Route::middleware(['auth', 'role:pimpinan,admin'])->prefix('laporan')->name('laporan.')->group(function(){
    Route::get('/',[PimpinanController::class,'index'])->name('index');

});

//PETUGAS CRUD Arsip & Kategori
Route::middleware(['auth', 'role:petugas,admin'])->prefix('arsip')->name('arsip.')->group(function(){
    //Rute CRUD Arsip
    Route::get('/', [ArsipController::class, 'index'])->name('index');
    Route::get('/create', [ArsipController::class, 'create'])->name('create');
    Route::post('/', [ArsipController::class, 'store'])->name('store');
    Route::get('/{arsip}/edit', [ArsipController::class, 'edit'])->name('edit');
    Route::put('/{arsip}', [ArsipController::class, 'update'])->name('update');
    Route::delete('/{arsip}', [ArsipController::class, 'destroy'])->name('destroy');
    //Rute CRUD Kategori
    Route::resource('kategori', KategoriController::class);
    Route::get('/{arsip}/view-pdf', [ArsipController::class, 'viewPdf'])->name('viewPdf');
});

//Admin CRUD User
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (){
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// RUTE DARURAT (Hapus nanti kalau sudah beres)
Route::get('/keluar', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
});



require __DIR__.'/auth.php';
