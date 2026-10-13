<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'home']);
Route::get('/jasa-foto-video', [PortfolioController::class, 'jasaFotoVidio']);
Route::get('/jasa-desain', [PortfolioController::class, 'jasaDesain']); // <-- Diubah dari /jasa-jasa-desain menjadi /jasa-desain
Route::get('/portofolio', [PortfolioController::class, 'portfolio']);
Route::get('/alur-kerja', [PortfolioController::class, 'alurKerja']);

Route::get('/portofolio/{id}', [PortfolioController::class, 'show'])->name('portfolio.show');