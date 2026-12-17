<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Assignments\AssignmentController;
use App\Http\Controllers\Api\Activities\ActivityStageController;
use App\Http\Controllers\Api\Budgets\ActivityBudgetController;
use App\Http\Controllers\Api\ActivityReports\ActivityReportController;
use App\Http\Controllers\Api\ActivityReports\ActivityReportItemController;
use App\Http\Controllers\Api\Admin\ActivityReportReviewController;

/*
|--------------------------------------------------------------------------
| API Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    // Login Petugas
    Route::post('/login', [AuthController::class, 'login']);

    // Endpoint yang membutuhkan autentikasi
    Route::middleware('auth:sanctum')->group(function () {

        // Logout Petugas
        Route::post('/logout', [AuthController::class, 'logout']);

        // Profil Petugas
        Route::get('/me', [AuthController::class, 'me']);
    });
});

/*
|--------------------------------------------------------------------------
| API Assignments
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('assignments')
    ->group(
        function () {
            Route::get('/', [AssignmentController::class, 'index']);
            Route::get('/{id}', [AssignmentController::class, 'show'])
                ->whereNumber('id');
        }
    );

Route::middleware('auth:sanctum')
    ->prefix('activity-stages')
    ->group(function () {
        Route::get('/', [ActivityStageController::class, 'index']);
    });

Route::middleware('auth:sanctum')
    ->prefix('assignments')
    ->group(function () {
        Route::get(
            '/{assignmentId}/activity-stages/{activityStageId}/budget',
            [ActivityBudgetController::class, 'show']
        )
            ->whereNumber('assignmentId')
            ->whereNumber('activityStageId');
    });

// ACTIVITY REPORTS
Route::middleware('auth:sanctum')
    ->prefix('activity-reports')
    ->group(function () {
        // Membuat laporan Draft
        Route::post('/', [ActivityReportController::class, 'store']);

        // Daftar laporan Petugas
        Route::get('/', [ActivityReportController::class, 'index']);

        // Detail laporan berdasarkan UUID
        Route::get('/{uuid}', [ActivityReportController::class, 'show']);

        // Menambahkan rincian kegiatan
        Route::post(
            '/{uuid}/items',
            [ActivityReportItemController::class, 'store']
        );

        // Mengirim laporan untuk pemeriksaan
        Route::post(
            '/{uuid}/submit',
            [ActivityReportController::class, 'submit']
        );
    });

// ACTIVITY REPORTS
Route::middleware('auth:sanctum')
    ->prefix('activity-reports')
    ->group(function () {
        Route::post('/', [ActivityReportController::class, 'store']);

        Route::post(
            '/{uuid}/items',
            [ActivityReportItemController::class, 'store']
        );
    });

Route::middleware('auth:sanctum')
    ->prefix('admin/activity-reports')
    ->group(function () {
        Route::get(
            '/',
            [ActivityReportReviewController::class, 'index']
        );

        Route::get(
            '/{uuid}',
            [ActivityReportReviewController::class, 'show']
        );
    });
