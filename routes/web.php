<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TamuController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/undangan/{id}', [DashboardController::class, 'detailUndangan'])
    ->name('undangan.detail');

Route::get('/undangan', [DashboardController::class, 'undangan'])
    ->name('undangan');

// Public RSVP endpoint for guests (submit from public detail page)
Route::post('/undangan/{id}/tamu/store', [TamuController::class, 'storePublic'])
    ->name('undangan.tamu.store');

/*
| AUTH (PUBLIK - TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/signin', [AuthController::class, 'showSigninForm'])
    ->name('signin');
Route::post('/signin', [AuthController::class, 'signin'])
    ->name('signin.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| SEMUA DASHBOARD WAJIB LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /* ===== ADMIN ===== */
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('dashboard'); // dashboard admin utama
Route::get('daftartamu', [TamuController::class, 'index'])
    ->name('dashboard.daftartamu');

    Route::prefix('dashboard/admin')->group(function () {
       Route::get('daftartamu', [TamuController::class, 'index'])
    ->name('dashboard.daftartamu');
        Route::get('/dataakun', [DashboardController::class, 'dataakun'])
            ->name('dashboard.dataakun');
        Route::get('/datastaf', [DashboardController::class, 'datastaf'])
            ->name('dashboard.datastaf');
        Route::get('/datatamudatang', [DashboardController::class, 'datatamudatang'])
            ->name('dashboard.datatamudatang');
        Route::get('/datatamubelumdatang', [DashboardController::class, 'datatamubelumdatang'])
            ->name('dashboard.datatamubelumdatang');
        Route::match(['get','post'],'/qrcode', [DashboardController::class, 'qrcode'])
            ->name('dashboard.qrcode');
       Route::get('/dashboard/scanqr', [TamuController::class, 'scanForm'])
    ->name('dashboard.scanqr.form');

Route::post('/dashboard/scanqr', [TamuController::class, 'scanProcess'])
    ->name('dashboard.scanqr');

        Route::match(['get','post'],'/laporan', [DashboardController::class, 'laporan'])
            ->name('dashboard.laporan');
    });
// Contoh Route yang benar:
Route::any('/scanqr/{id}', [DashboardController::class, 'scanqr'])->name('scanqr');
    /* ===== STAF ===== */
    Route::get('/dashboard/staf', [DashboardController::class, 'staf'])
        ->name('dashboard.staf');

    /* ===== TAMU ===== */
    Route::get('/dashboard/tamu', [DashboardController::class, 'tamu'])
        ->name('dashboard.tamu');

    /* ===== CRUD TAMU (ADMIN) ===== */
Route::get('/dashboard/admin/createtamu', [TamuController::class, 'create'])
    ->name('dashboard.admin.createtamu');
Route::post('/dashboard/admin/tamu/store', [TamuController::class, 'store'])
    ->name('dashboard.tamu.store');
Route::get('/dashboard/admin/tamu/{id}/edit', [TamuController::class, 'edit'])
    ->name('dashboard.tamu.edit');
Route::put('/dashboard/admin/tamu/{id}', [TamuController::class, 'update'])
    ->name('dashboard.tamu.update');
Route::delete('/dashboard/admin/tamu/{id}', [TamuController::class, 'destroy'])
    ->name('dashboard.tamu.destroy');

    /* ===== CRUD USER (ADMIN) ===== */
Route::get('/dashboard/admin/user/{id}/edit', [DashboardController::class, 'editUser'])
    ->name('dashboard.user.edit');
Route::put('/dashboard/admin/user/{id}', [DashboardController::class, 'updateUser'])
    ->name('dashboard.user.update');
Route::delete('/dashboard/admin/user/{id}', [DashboardController::class, 'destroyUser'])
    ->name('dashboard.user.destroy');
Route::post('/dashboard/admin/user/{id}/impersonate', [DashboardController::class, 'impersonateUser'])
    ->name('dashboard.user.impersonate');
Route::post('/dashboard/admin/impersonate/exit', [DashboardController::class, 'exitImpersonate'])
    ->name('dashboard.impersonate.exit');

    /* ===== CRUD UNDANGAN (ADMIN) ===== */
Route::get('/dashboard/admin/undangan', [DashboardController::class, 'indexundangan'])
    ->name('dashboard.admin.undangan');
Route::get('/dashboard/admin/undangan/create', [DashboardController::class, 'createundangan'])
    ->name('dashboard.admin.undangan.create');
Route::post('/dashboard/admin/undangan/store', [DashboardController::class, 'storeundangan'])
    ->name('dashboard.undangan.store');
Route::get('/dashboard/admin/undangan/{id}/edit', [DashboardController::class, 'editundangan'])
    ->name('dashboard.undangan.edit');
Route::put('/dashboard/admin/undangan/{id}', [DashboardController::class, 'updateundangan'])
    ->name('dashboard.undangan.update');
Route::delete('/dashboard/admin/undangan/{id}', [DashboardController::class, 'destroyundangan'])
    ->name('dashboard.undangan.destroy');
});
