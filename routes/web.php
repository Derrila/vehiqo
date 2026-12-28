<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Partie de Salim : tableau de bord et documents
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/document', '/documents');
Route::get('/documents', [DocumentController::class, 'index'])->name('document.index');
Route::get('/documentCreate', [DocumentController::class, 'create'])->name('document.create');
Route::post('/documentStore', [DocumentController::class, 'store'])->name('document.store');
Route::get('/document/{id}', [DocumentController::class, 'show'])->name('document.show');
Route::put('/documentUpdate/{id}', [DocumentController::class, 'update'])->name('document.update');
Route::delete('/documentDelete/{id}', [DocumentController::class, 'destroy'])->name('document.destroy');
Route::get('/documentDownload/{id}', [DocumentController::class, 'download'])->name('document.download');
