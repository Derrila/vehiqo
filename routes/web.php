<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GarageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');
Route::view('/preview', 'vehicles.preview')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/garage/status', [AuthController::class, 'garageStatus'])
    ->middleware(['auth', 'role:garage'])->name('garage.status');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/garages', [GarageController::class, 'index'])->name('garages.index');
    Route::patch('/garages/{garage}', [GarageController::class, 'update'])->name('garages.update');
    Route::patch('/users/{user}/status', [GarageController::class, 'updateUserStatus'])->name('users.status');
});

Route::middleware(['auth', 'role:admin,garage', 'garage.valide'])->group(function (): void {
    Route::get('/interventions', [InterventionController::class, 'index'])->name('interventions.index');
    Route::get('/interventions/create', [InterventionController::class, 'create'])->name('interventions.create');
    Route::post('/interventions', [InterventionController::class, 'store'])->name('interventions.store');
    Route::get('/interventions/{intervention}/facture', [InterventionController::class, 'downloadInvoice'])->name('interventions.facture');
    Route::get('/api/last-km', [InterventionController::class, 'lastKm'])->name('api.last-km');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/document', '/documents');
Route::get('/documents', [DocumentController::class, 'index'])->name('document.index');
Route::get('/documentCreate', [DocumentController::class, 'create'])->name('document.create');
Route::post('/documentStore', [DocumentController::class, 'store'])->name('document.store');
Route::get('/document/{id}', [DocumentController::class, 'show'])->name('document.show');
Route::put('/documentUpdate/{id}', [DocumentController::class, 'update'])->name('document.update');
Route::delete('/documentDelete/{id}', [DocumentController::class, 'destroy'])->name('document.destroy');
Route::get('/documentDownload/{id}', [DocumentController::class, 'download'])->name('document.download');