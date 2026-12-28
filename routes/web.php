<?php

use Illuminate\Support\Facades\Route;

// Page d'aperçu autonome : les données de démonstration sont dans la vue.
Route::view('/', 'vehicles.preview')->name('home');
