<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index']);
Route::get('/api/projects', [PortfolioController::class, 'projects']);
Route::post('/api/contact', [PortfolioController::class, 'contact']);
