<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminTestimonialController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\PortfolioController;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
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

    // CRUD Portfolio (export-pdf diletakkan sebelum /{id})
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('admin.projects.create');
    Route::get('/projects/export-pdf', [AdminProjectController::class, 'exportPdf'])->name('admin.projects.exportPdf');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/projects/{id}/edit', [AdminProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/projects/{id}', [AdminProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/projects/{id}', [AdminProjectController::class, 'destroy'])->name('admin.projects.destroy');

    // CRUD Testimoni (export-pdf diletakkan sebelum resource)
    Route::get('/testimonials/export-pdf', [AdminTestimonialController::class, 'exportPdf'])->name('admin.testimonials.exportPdf');
    Route::resource('testimonials', AdminTestimonialController::class)->names('admin.testimonials');

    // CRUD Jasa Foto & Video / Jasa Desain
    Route::get('/services/{type}', [AdminServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/{type}/create', [AdminServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services/{type}', [AdminServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{type}/{id}/edit', [AdminServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{type}/{id}', [AdminServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{type}/{id}', [AdminServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Data Users (AJAX + Sanctum Token + Export PDF)
    Route::get('/users/export-pdf', function () {
        $users = User::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.users.pdf', compact('users'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-users.pdf');
    })->name('admin.users.exportPdf');

    Route::get('/users', function () {
        $user = request()->user();
        $token = $user ? $user->createToken('admin-web-session')->plainTextToken : '';

        return view('admin.users.index', [
            'token' => $token,
        ]);
    })->name('admin.users.index');
});