<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityBudgetExportController;
use App\Http\Controllers\LandExportController;
use App\Http\Controllers\FarmerExportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get(
        '/activity-budgets/{activityBudget}/pdf',
        [ActivityBudgetExportController::class, 'pdf']
    )->name('admin.activity-budgets.pdf');

    Route::get(
        '/activity-budgets/{activityBudget}/excel',
        [ActivityBudgetExportController::class, 'excel']
    )->name('admin.activity-budgets.excel');

    Route::get('/lands/export/pdf', [LandExportController::class, 'pdf'])
        ->name('admin.lands.export.pdf');

    Route::get('/exports/farmers/pdf', [
        FarmerExportController::class,
        'export',
    ])->name('farmers.export.pdf');
});
