<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\ReceiptController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔥 TAMBAHAN REGISTER (AMAN GA NYENTUH YANG LAIN)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth.session', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])
            ->name('dashboard');

        Route::resource('products', ProductController::class);

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/top-stock', [ReportController::class, 'topStock'])->name('top-stock');
            Route::get('/low-stock', [ReportController::class, 'lowStock'])->name('low-stock');
            Route::get('/log-activity', [ReportController::class, 'logActivity'])->name('log-activity');
        });
});


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')
    ->middleware(['auth.session', 'role:petugas'])
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('products', ProductController::class);

        // STOCK
        Route::post('/products/{id}/stock-in', [PetugasController::class, 'stockIn'])->name('stock.in');
        Route::post('/products/{id}/stock-out', [PetugasController::class, 'stockOut'])->name('stock.out');

        Route::get('/low-stock', [PetugasController::class, 'lowStock'])->name('low-stock');

        // REPORT
        Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');

        // RECEIPT
        Route::prefix('receipts')->name('receipts.')->group(function () {
            Route::get('/', [ReportController::class, 'receiptIndex'])->name('index');
            Route::get('/create', [ReportController::class, 'receiptCreate'])->name('create');
            Route::post('/', [ReportController::class, 'receiptStore'])->name('store');
            Route::get('/{id}', [ReportController::class, 'receiptShow'])->name('show');
            Route::get('/{id}/print', [ReportController::class, 'receiptPrint'])->name('print');
        });
});


/*
|--------------------------------------------------------------------------
| 🔥 TAMBAHAN GLOBAL RECEIPT (INI YANG KAMU MAU)
|--------------------------------------------------------------------------
*/
Route::get('/receipt/{id}', [ReceiptController::class, 'show'])->name('receipt.show');
Route::get('/receipt/{id}/download', [ReceiptController::class, 'downloadPdf'])
    ->name('receipt.download');


/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (session()->has('user')) {
        $role = session('user')['role'];

        if ($role == 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/petugas/dashboard');
        }
    }

    return view('welcome');
});