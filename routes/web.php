<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home']);
Route::get('/jasa-foto-video', [PortfolioController::class, 'jasaFotoVidio']);
Route::get('/jasa-desain', [PortfolioController::class, 'jasaDesain']);
Route::get('/portofolio', [PortfolioController::class, 'portfolio']);
Route::get('/alur-kerja', [PortfolioController::class, 'alurKerja']);

Route::get('/portofolio/{id}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Fallback nama route 'login' jika middleware auth mengarahkan ke /login
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Route login & logout admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminProjectController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('admin.projects.create');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/projects/{id}/edit', [AdminProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/projects/{id}', [AdminProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/projects/{id}', [AdminProjectController::class, 'destroy'])->name('admin.projects.destroy');
    Route::get('/projects/export-pdf', [AdminProjectController::class, 'exportPdf'])->name('admin.projects.exportPdf');

    Route::get('/users', function () {
        $user = auth()->user();
        $token = $user ? $user->createToken('admin-web-session')->plainTextToken : '';

        return view('admin.users.index', compact('token'));
    })->name('admin.users.index');
});