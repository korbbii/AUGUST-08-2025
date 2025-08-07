<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Room routes - specific routes first to avoid conflicts
Route::get('rooms/all', [RoomController::class, 'getAll']); // Get all rooms for client-side pagination
Route::get('rooms/type/{type}', [RoomController::class, 'getByType']);
Route::post('rooms/available', [RoomController::class, 'getAvailableRooms']);

// Drafts API for fetching all drafts
Route::get('drafts', [App\Http\Controllers\DraftsController::class, 'index']);

// Get specific draft by ID
Route::get('drafts/{id}', [App\Http\Controllers\DraftsController::class, 'show']);

// Save schedule as draft
Route::post('drafts/save', [App\Http\Controllers\DraftsController::class, 'saveDraft']);

// Resource routes last
Route::apiResource('rooms', RoomController::class);

// Schedule automation routes
Route::post('schedule/generate', [App\Http\Controllers\AutomateScheduleController::class, 'generateSchedule']);
Route::get('schedule/get', [App\Http\Controllers\AutomateScheduleController::class, 'getSchedules']);
Route::get('schedule/get-by-group', [App\Http\Controllers\AutomateScheduleController::class, 'getScheduleByGroupId']);
Route::get('schedule/test-time-formats', [App\Http\Controllers\AutomateScheduleController::class, 'testTimeFormats']);
Route::get('schedule/test-database', [App\Http\Controllers\AutomateScheduleController::class, 'testDatabase']);
Route::get('schedule/debug-data', [App\Http\Controllers\AutomateScheduleController::class, 'debugData']);

// History routes
Route::get('history', [App\Http\Controllers\HistoryController::class, 'index']);
Route::get('history/room/{room}', [App\Http\Controllers\HistoryController::class, 'getRoomHistory']);
Route::get('history/instructor', [App\Http\Controllers\HistoryController::class, 'getInstructorHistory']);
Route::get('history/subject', [App\Http\Controllers\HistoryController::class, 'getSubjectHistory']);
Route::get('history/statistics', [App\Http\Controllers\HistoryController::class, 'getStatistics']);
Route::get('history/conflicts', [App\Http\Controllers\HistoryController::class, 'getConflictsHistory']);
Route::get('history/export', [App\Http\Controllers\HistoryController::class, 'exportHistory']);
Route::get('history/recent', [App\Http\Controllers\HistoryController::class, 'getRecentChanges']);
