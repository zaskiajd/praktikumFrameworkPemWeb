<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('auth.login'); });
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); });

Route::middleware([])->group(function() {
    Route::get('/dashboard', function () { return view('dashboard'); });
    Route::get('/profil', function () { return view('profil.index'); });
    Route::get('/krs', function () { return view('krs.index'); });
    Route::get('/khs', function () { return view('khs.index'); });
    Route::get('/jadwal', function () { return view('jadwal.index'); });
    Route::get('/matkul', function () { return view('matkul.index'); });
});
