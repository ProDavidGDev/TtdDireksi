<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentActionController;
use App\Http\Controllers\UnitDocumentController;
use App\Http\Controllers\TriageController;
use App\Http\Controllers\PostAccController;
use App\Http\Controllers\SecretaryFinalizeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\SignatureProofController;

/*
|--------------------------------------------------------------------------
| Auth routes (login, logout, register*)
|--------------------------------------------------------------------------
*/
Auth::routes(); // jika mau tutup register publik: Auth::routes(['register' => false]);

/*
|--------------------------------------------------------------------------
| App routes (wajib login)
|--------------------------------------------------------------------------
*/
Route::get('signatures/verify/{token}', SignatureProofController::class)->name('signatures.proof');

Route::middleware(['auth'])->group(function () {

    // optional: redirect home per-role
    Route::get('/', function () {
        $u = auth()->user();
        if ($u->role === 'admin') return redirect()->route('admin.users.index');
        return redirect()->route('documents.index');
    })->name('home');

    // Dokumen umum (list/detail/rekap)
    Route::resource('documents', DocumentController::class);
    Route::get('rekap', [DocumentController::class,'rekap'])->name('documents.rekap');

    // Unit: ajukan dokumen
    Route::middleware('role:unit')->prefix('unit')->name('unit.')->group(function () {
        Route::get('documents', [UnitDocumentController::class,'index'])->name('documents.index');
        Route::get('documents/create', [UnitDocumentController::class,'create'])->name('documents.create');
        Route::post('documents', [UnitDocumentController::class,'store'])->name('documents.store');
    });

    // Kepala Legal: triage tahap 1 + pasca-ACC
    Route::middleware('role:head_legal')->group(function () {
        Route::get('triage/legal', [TriageController::class,'queueLegal'])->name('triage.legal');
        Route::post('documents/{document}/deliver', [PostAccController::class,'deliver'])->name('documents.deliver');
        Route::post('documents/{document}/forward-to-secretary', [TriageController::class,'forwardToSecretary'])->name('documents.forward_secretary');
        Route::post('documents/{document}/return-to-unit', [TriageController::class,'returnToUnit'])->name('documents.return_unit');
        Route::post('documents/{document}/post-acc', [PostAccController::class,'store'])->name('documents.post_acc');
        Route::post('documents/{document}/lock-visibility', [PostAccController::class,'lockVisibility'])
        ->name('documents.lock_visibility');
    });

    // Sekretaris: triage tahap 2 + finalisasi
Route::middleware('role:secretary')->group(function () {
    // Halaman triage sekretaris (lihat semua: antrian & riwayat)
    Route::get('triage/secretary', [TriageController::class, 'queueSecretary'])
        ->name('triage.secretary');

    // Sekretaris bisa meneruskan langsung ke Direktur
    Route::post('documents/{document}/forward-to-director', [TriageController::class, 'forwardToDirector'])
        ->name('documents.forward_director');

    // Finalisasi sekretaris (set PENDING/DONE/CANCEL + released_at, lampiran)
    Route::post('documents/{document}/finalize', [SecretaryFinalizeController::class, 'finalize'])
        ->name('documents.finalize');
});

Route::middleware('role:head_legal,secretary')->group(function () {
    // Sembunyikan detail dari Unit (lock visibility)
    Route::post('documents/{document}/lock-visibility', [PostAccController::class, 'lockVisibility'])
        ->name('documents.lock_visibility');

    // (opsional) Serahkan ke Unit — dibutuhkan sekretaris saat dokumen tidak perlu stempel
    Route::post('documents/{document}/deliver', [PostAccController::class, 'deliver'])
        ->name('documents.deliver');
});

    // Direktur: tanda tangan web + ACC/NO/REVISI
    Route::middleware('role:director')->group(function () {
    Route::get('documents/{document}/sign',   [DocumentActionController::class,'signForm'])->name('documents.sign_form');
    Route::post('documents/{document}/sign',  [DocumentActionController::class,'signStore'])->name('documents.sign_store');
    Route::post('documents/{document}/generate-qr', [DocumentActionController::class,'generateQr'])->name('documents.generate_qr');
    Route::post('documents/{document}/approve',[DocumentActionController::class,'approve'])->name('documents.approve');
    Route::post('documents/{document}/reject', [DocumentActionController::class,'reject'])->name('documents.reject');
    Route::post('documents/{document}/revise', [DocumentActionController::class,'revise'])->name('documents.revise');
});


    // Admin: kelola user & role
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [AdminUserController::class,'index'])->name('users.index');
        Route::post('users', [AdminUserController::class,'store'])->name('users.store');
        Route::put('users/{user}', [AdminUserController::class,'update'])->name('users.update');
        Route::post('users/{user}/reset-password', [AdminUserController::class,'resetPassword'])->name('users.reset_password');

        Route::get('roles', [AdminRoleController::class,'index'])->name('roles.index');
        Route::post('roles', [AdminRoleController::class,'store'])->name('roles.store');
    });
});
