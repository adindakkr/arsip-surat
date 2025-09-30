<?php

use App\Http\Controllers\SuratController;
use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\AboutController;

Route::get('/', [SuratController::class, 'index'])->name('home');

// CRUD Surat (sudah otomatis ada index, create, store, show, edit, update, destroy)
Route::resource('surat', SuratController::class);

// Route khusus download
Route::get('surat/{id}/download', [SuratController::class, 'download'])->name('surat.download');

// CRUD Kategori
Route::resource('kategori', KategoriSuratController::class);

// About
Route::get('about', [AboutController::class, 'index'])->name('about');





