<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::view('/home/overview', 'home.overview')->name('home.overview');

    Route::middleware('role:unit')->group(function () {
        Route::get('documents/logs', [DocumentController::class, 'logs'])->name('documents.logs');
        Route::resource('documents', DocumentController::class)->only([
            'index', 'create', 'store', 'show', 'edit', 'update',
        ]);
    });

    Route::prefix('review')->name('review.')->middleware('role:legal,secretary')->group(function () {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::post('documents/{document}/claim', [ReviewController::class, 'claim'])->name('claim');
        Route::get('documents/{document}', [ReviewController::class, 'show'])->name('show');
        Route::post('documents/{document}/forward', [ReviewController::class, 'forward'])->name('forward');
        Route::post('documents/{document}/return', [ReviewController::class, 'returnToUnit'])->name('return');
        Route::post('documents/{document}/status', [ReviewController::class, 'updateStatus'])->name('status');
        Route::post('documents/{document}/finalize', [ReviewController::class, 'finalizeByLegal'])->name('finalize');
    });

    Route::prefix('director')->name('director.')->middleware('role:director')->group(function () {
        Route::get('/', [DirectorController::class, 'index'])->name('index');
        Route::get('documents/{document}', [DirectorController::class, 'show'])->name('show');
        Route::post('documents/{document}/approve', [DirectorController::class, 'approve'])->name('approve');
        Route::post('documents/{document}/revision', [DirectorController::class, 'requestRevision'])->name('revision');
        Route::post('documents/{document}/reject', [DirectorController::class, 'reject'])->name('reject');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin,superadmin')->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);
    });
});

Route::get('signature/info/{document}', [DirectorController::class, 'signatureInfo'])
    ->name('signature.info');
