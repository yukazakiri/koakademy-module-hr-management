<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\HrManagement\Http\Controllers\HrAttendanceController;
use Modules\HrManagement\Http\Controllers\HrDashboardController;
use Modules\HrManagement\Http\Controllers\HrEvaluationController;
use Modules\HrManagement\Http\Controllers\HrLeaveController;
use Modules\HrManagement\Http\Controllers\HrPeopleController;
use Modules\HrManagement\Http\Middleware\HrAdminMiddleware;

$adminPrefix = (string) config('hr-management.admin_prefix', 'administrators/hr-management');

Route::prefix($adminPrefix)
    ->name('administrators.hr-management.')
    ->middleware(['web', HrAdminMiddleware::class])
    ->group(function (): void {
        Route::get('/', [HrDashboardController::class, 'index'])->name('index');

        Route::prefix('people')->name('people.')->group(function (): void {
            Route::get('/', [HrPeopleController::class, 'index'])->name('index');
            Route::get('/create', [HrPeopleController::class, 'create'])->name('create');
            Route::post('/', [HrPeopleController::class, 'store'])->name('store');
            Route::get('/{person}/edit', [HrPeopleController::class, 'edit'])->name('edit');
            Route::put('/{person}', [HrPeopleController::class, 'update'])->name('update');
            Route::delete('/{person}', [HrPeopleController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('attendance')->name('attendance.')->group(function (): void {
            Route::get('/', [HrAttendanceController::class, 'index'])->name('index');
            Route::post('/logs', [HrAttendanceController::class, 'storeLog'])->name('logs.store');
            Route::put('/logs/{log}', [HrAttendanceController::class, 'updateLog'])->name('logs.update');
            Route::post('/corrections', [HrAttendanceController::class, 'storeCorrection'])->name('corrections.store');
            Route::post('/corrections/{correction}/approve', [HrAttendanceController::class, 'approveCorrection'])->name('corrections.approve');
            Route::post('/corrections/{correction}/reject', [HrAttendanceController::class, 'rejectCorrection'])->name('corrections.reject');
        });

        Route::prefix('leave')->name('leave.')->group(function (): void {
            Route::get('/', [HrLeaveController::class, 'index'])->name('index');
            Route::post('/types', [HrLeaveController::class, 'storeType'])->name('types.store');
            Route::post('/balances', [HrLeaveController::class, 'storeBalance'])->name('balances.store');
            Route::post('/requests', [HrLeaveController::class, 'storeRequest'])->name('requests.store');
            Route::post('/requests/{leaveRequest}/approve', [HrLeaveController::class, 'approveRequest'])->name('requests.approve');
            Route::post('/requests/{leaveRequest}/reject', [HrLeaveController::class, 'rejectRequest'])->name('requests.reject');
            Route::post('/requests/{leaveRequest}/cancel', [HrLeaveController::class, 'cancelRequest'])->name('requests.cancel');
        });

        Route::prefix('evaluations')->name('evaluations.')->group(function (): void {
            Route::get('/', [HrEvaluationController::class, 'index'])->name('index');
            Route::post('/templates', [HrEvaluationController::class, 'storeTemplate'])->name('templates.store');
            Route::post('/', [HrEvaluationController::class, 'store'])->name('store');
            Route::put('/{evaluation}', [HrEvaluationController::class, 'update'])->name('update');
            Route::post('/{evaluation}/submit', [HrEvaluationController::class, 'submit'])->name('submit');
            Route::post('/{evaluation}/finalize', [HrEvaluationController::class, 'finalize'])->name('finalize');
        });
    });
