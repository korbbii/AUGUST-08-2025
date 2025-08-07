<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutomateScheduleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('GenerateSched');
});

Route::get('/export', [App\Http\Controllers\ExportSchedController::class, 'export'])->name('export.schedule');

// Test route for consolidation
Route::get('/test-consolidation', [AutomateScheduleController::class, 'testConsolidation']);

// Debug route for subject consistency
Route::post('/debug-subject-consistency', [AutomateScheduleController::class, 'debugSubjectConsistency']);
