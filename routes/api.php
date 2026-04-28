<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ShiftController;
use App\Http\Controllers\Api\LeaveController;
use App\Http\Controllers\Api\EmployeeTimeLogsController;
use App\Http\Controllers\Api\FeatureController;
use App\Http\Controllers\Api\RoleController;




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

// Leave Routes
// Route::get('/leaves', [LeaveController::class, 'index']);
// Route::post('/leave', [LeaveController::class, 'store']);
// Route::get('/leave/{uuid}', [LeaveController::class, 'getEmployeeLeavesByEmployeeUuid']);

// // Attendance Routes
// Route::get('/attendances', [AttendanceController::class, 'index']);
// Route::post('/attendance', [AttendanceController::class, 'store']);
// Route::post('/attendances/generate-attendance-period', [AttendanceController::class, 'generateAttendancePeriodFilteredByEmployeeLeaves']);

// // Employee Working Day Routes
// Route::get('/shifts', [ShiftController::class, 'index']);
// Route::post('/shift', [ShiftController::class, 'store']);
// Route::get('/shift/shift-by-name', [ShiftController::class, 'getShiftByName']);

// // Employee Time Logs
// Route::get('/employee-time-log/{uuid}', [EmployeeTimeLogsController::class, 'getEmployeeTimeLogs']);
// Route::get('/employee-time-log/latest/{uuid}', [EmployeeTimeLogsController::class, 'GetEmployeeLatestTimeLog']);

// Role
Route::get('/role/{role}', [RoleController::class, 'show']);

// Department Routes
// Route::get('/departments', [DepartmentController::class, 'index']);
// Route::get('/departments/create', [DepartmentController::class, 'create']);
// Route::post('/departments', [DepartmentController::class, 'store']);
// Route::get('/departments/{department}', [DepartmentController::class, 'show']);
// Route::patch('/departments/{department}', [DepartmentController::class, 'update']);
// Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

// Job Posting Routes
// Route::get('/jobPostings', [JobPostingController::class, 'index']);
// Route::get('/jobPostings/create', [JobPostingController::class, 'create']);
// Route::post('/jobPostings', [JobPostingController::class, 'store']);
// Route::get('/jobPostings/{jobPosting}', [JobPostingController::class, 'show']);
// Route::get('/jobPostings/{jobPosting}/edit', [JobPostingController::class, 'edit']);
// Route::patch('/jobPostings/{jobPosting}', [JobPostingController::class, 'update']);
// Route::delete('/jobPostings/{jobPosting}', [JobPostingController::class, 'destroy']);


// Roles Routes
// Route::get('/roles', [RoleController::class, 'index']);
// Route::get('/roles/create', [RoleController::class, 'create']);
// Route::post('/roles', [RoleController::class, 'store']);
// Route::get('/roles/{role}', [RoleController::class, 'show']);
// Route::get('/roles/{role}/edit', [RoleController::class, 'edit']);
// Route::patch('/roles/{role}', [RoleController::class, 'update']);
// Route::delete('/roles/{role}', [RoleController::class, 'destroy']);


// // Employee Routes
// Route::get('/employees', [EmployeeController::class, 'index']);
// Route::post('/employee', [EmployeeController::class, 'store'])->name('storeEmployee');
// Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');
Route::get('employee/employee-shift/{employee}', [EmployeeController::class, 'GetEmployeeShiftByEmployeeUuid']);
// Route::patch('/employees/{id}', [EmployeeController::class, 'update']);
