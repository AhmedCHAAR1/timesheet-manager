<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\WorkPackageController;
use App\Http\Controllers\Api\TimesheetController;
use App\Http\Controllers\Api\SignatureController;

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

Route::post('/projects/find-by-person-and-month', [ProjectController::class, 'findByPersonAndMonth']);

Route::get('/people', [ProjectController::class, 'getUniquePeople']);

// --- Project Routes ---
Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);
Route::put('/projects/{project}', [ProjectController::class, 'update']);
Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

// --- Work Packages ---
Route::get('/projects/{project}/wps', [WorkPackageController::class, 'index']);
Route::post('/projects/{project}/wps', [WorkPackageController::class, 'store']);
Route::put('/work-packages/{workPackage}', [WorkPackageController::class, 'update']);
Route::delete('/work-packages/{workPackage}', [WorkPackageController::class, 'destroy']);

// --- Timesheet Entries ---
Route::get('/projects/{project}/timesheets', [TimesheetController::class, 'index']);
Route::post('/projects/{project}/timesheets', [TimesheetController::class, 'store']);
Route::put('/timesheets/{timesheet}', [TimesheetController::class, 'update']);
Route::delete('/timesheets/{timesheet}', [TimesheetController::class, 'destroy']);

// --- Signature Routes ---
Route::get('/projects/{project}/signatures', [SignatureController::class, 'index']); // Get all signatures for a project
Route::post('/projects/{project}/signatures', [SignatureController::class, 'store']);   // Add a new signature
Route::put('/signatures/{signature}', [SignatureController::class, 'update']);       // Update a signature
Route::delete('/signatures/{signature}', [SignatureController::class, 'destroy']); // Delete a signature



// --- Export Route ---
Route::post('/timesheets/export', [TimesheetController::class, 'exportMonthlyReport']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});