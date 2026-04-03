<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/tentang-seleksi', function () {
    return view('tentang-seleksi');
})->name('tentang-seleksi');

Route::get('/tim-pengembang', function () {
    return view('tim-pengembang');
})->name('tim-pengembang');

Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');

// Public Verification Route (no auth required)
Route::get('/verify/{token}', [\App\Http\Controllers\VerificationController::class, 'verify'])->name('verify.certificate');

// Siswa Login Routes - REMOVED: Now using unified /login
// Redirect old siswa login URL to main login
Route::get('/siswa/login', function () {
    return redirect()->route('login');
})->name('siswa.login');

// Logout route
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Redirect dashboard based on role
Route::get('dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('siswa.dashboard');
})->middleware(['auth'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    
    Route::prefix('peserta')->name('peserta.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Peserta\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Admin\Peserta\Create::class)->name('create');
        Route::get('/{peserta}/edit', \App\Livewire\Admin\Peserta\Edit::class)->name('edit');
        Route::get('/import', \App\Livewire\Admin\Peserta\Import::class)->name('import');
        Route::get('/template', [\App\Http\Controllers\TemplateController::class, 'downloadImportTemplate'])->name('template');
    });
    
    Route::get('/siswa-terbaik', \App\Livewire\Admin\SiswaTerbaik\Index::class)->name('siswa-terbaik.index');
    
    Route::prefix('flow-kelulusan')->name('flow-kelulusan.')->group(function () {
        Route::get('/', \App\Livewire\Admin\FlowKelulusan\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Admin\FlowKelulusan\Create::class)->name('create');
        Route::get('/{id}/edit', \App\Livewire\Admin\FlowKelulusan\Create::class)->name('edit');
    });
    
    Route::get('/kelulusan', \App\Livewire\Admin\Kelulusan\Index::class)->name('kelulusan.index');
    
    Route::prefix('manage-admin')->name('manage-admin.')->group(function () {
        Route::get('/', \App\Livewire\Admin\ManageAdmin\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Admin\ManageAdmin\Create::class)->name('create');
        Route::get('/{admin}/edit', \App\Livewire\Admin\ManageAdmin\Edit::class)->name('edit');
        Route::get('/{admin}/verify-otp', \App\Livewire\Admin\ManageAdmin\VerifyEmailOtp::class)->name('verify-otp');
    });
});

// Siswa Routes
Route::middleware(['auth', 'siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Siswa\Dashboard::class)->name('dashboard');
    Route::get('/hasil-seleksi', \App\Livewire\Siswa\HasilSeleksi::class)->name('hasil-seleksi');
});

// Profile Routes (both roles)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/photo', \App\Livewire\Profile\UpdateProfilePhoto::class)->name('profile.photo');
});

require __DIR__.'/settings.php';

// Fallback route - must be at the very end
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
