<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// 4 Menu Utama
Route::get('/', [PortfolioController::class, 'home']);
Route::get('/jasa-foto-video', [PortfolioController::class, 'jasaFotoVidio']);
Route::get('/jasa-jasa-desain', [PortfolioController::class, 'jasaDesain']);
Route::get('/portofolio', [PortfolioController::class, 'portfolio']);
Route::get('/alur-kerja', [PortfolioController::class, 'alurKerja']);

// Rute Detail Portofolio saat diklik
Route::get('/portofolio/{id}', [PortfolioController::class, 'show'])->name('portfolio.show');