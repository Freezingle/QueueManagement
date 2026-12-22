<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StaffQueueController;
use App\Http\Controllers\StaffRegistrationController;

Route::get('/', [CustomerController::class, 'index'])
    ->name('customer.index');

Route::post('/tickets', [CustomerController::class, 'store'])
    ->name('customer.store');

Route::get('/tickets/{id}', [CustomerController::class, 'show'])
    ->name('customer.ticket');

Route::get('/tickets/{id}/status', [CustomerController::class, 'status'])
    ->name('customer.ticket.status');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])
        ->name('dashboard');

    Route::redirect('/staff/dashboard', '/dashboard')
        ->name('staff.dashboard');

    Route::post('/staff/call-next', [StaffQueueController::class, 'callNext'])
        ->name('staff.call-next');

    Route::post('/staff/complete', [StaffQueueController::class, 'completeCurrent'])
        ->name('staff.complete');

    Route::post('/staff/skip', [StaffQueueController::class, 'skipCurrent'])
        ->name('staff.skip');

    Route::post('/staff/tickets/{id}/skip', [StaffQueueController::class, 'skipTicket'])
        ->name('staff.tickets.skip');

    Route::get('/staff/dashboard/status', [StaffDashboardController::class, 'status'])
        ->name('staff.dashboard.status');

    Route::get('/staff/register', [StaffRegistrationController::class, 'create'])
        ->name('staff.register');

    Route::post('/staff/register', [StaffRegistrationController::class, 'store'])
        ->name('staff.register.store');
});

require __DIR__.'/auth.php';
