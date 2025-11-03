<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController; 
use App\Http\Controllers\MahasiswaController; 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';

Route::get('/', function () { 
    return view('welcome'); // Route langsung Views tanpa controller 
}); 
 
// Auth Routes 
Route::get('/register', [RegisterController::class, 'create'])->name('register'); 
Route::post('/register', [RegisterController::class, 'store']); 
 
Route::get('/login', [LoginController::class, 'create'])->name('login'); 
Route::post('/login', [LoginController::class, 'store']); 
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout'); 
 
// Protected Routes 
Route::middleware('auth')->group(function () { 
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard'); 
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile'); 
    
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']); // Route ‘/mahasiswa’ 
    Route::get('/mahasiswa/get-data', [MahasiswaController::class, 'getData'])->name('mahasiswa.get-data'); // Route JSON ‘/mahasiswa/get-data’ 
 
});
