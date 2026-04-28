<?php

use App\Http\Controllers\AccountabilityController;
use App\Http\Controllers\MyInfoController;
use App\Http\Controllers\MyRequestController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\OffboardingController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ShiftScheduleController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\AssetController;
use App\Models\Asset;
use Illuminate\Http\Request;
use App\Http\Controllers\SalaryGradeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ApprovalChainController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\OrganizationalUnitController;
use App\Http\Controllers\ActiveOrganizationController;
use App\Http\Middleware\RoleBasedAccess;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/positionsavailable', [CareerController::class, 'index'])->name('positionsavailable');

Route::get('/', function () {
    return Inertia::render('auth/Login', [
        'canRegister' => Features::enabled(Features::registration()),
        'canResetPassword' => Features::enabled(Features::resetPasswords()),
        'status' => session('status'),
    ]);
})->name('home');

// Removed middleware(['auth', 'verified'])
Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->name('dashboard');

// Additional HRIS pages

Route::get('/reports', fn() => Inertia::render('Reports'))->name('reports');

Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants');
Route::get('/applicants/{uuid}', [ApplicantController::class, 'view'])->name('applicants.view');
Route::post('/applicants/{applicant}/approve', [ApplicantController::class, 'approve'])->name('applicants.approve');
Route::post('/applicants/{applicant}/reject', [ApplicantController::class, 'reject'])->name('applicants.reject');
Route::put('/applicants/{applicant}', [ApplicantController::class, 'update'])->name('applicant_update');
Route::delete('/applicants{applicant}', [ApplicantController::class, 'destroy'])->name('applicant_delete');
Route::post('/positionsavailable/apply', [ApplicantController::class, 'store'])->name('application_submit');

// Route::get('/accountability', [AssetEmployeeController::class, 'index'])->name('accountability');
// Route::post('/accountability/create', [AssetEmployeeController::class, 'store'])->name('accountability_store');
// Route::put('/accountability/{accountability}', [AssetEmployeeController::class, 'update'])->name('accountability_update');
// Route::delete('/accountability/{accountability}', [AssetEmployeeController::class, 'destroy'])->name('accountability_delete');

Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
Route::get('/attendance/create/{employee}', [AttendanceController::class, 'createAttendance'])->name('create_attendance');
Route::post('/import-excel', [AttendanceController::class, 'importExcelFile'])->name('import_excel');
Route::get('/attendance/generate-dates', [AttendanceController::class, 'generateDates'])->name('generate_dates');
Route::post('/attendance', [AttendanceController::class, 'storeEmployeeTimeLogs'])->name('store_employee_time_logs');


Route::get('/people/employees/create-employee', [EmployeeController::class, 'create'])
    ->name('employee_create');

Route::post('/people/employees/store', [EmployeeController::class, 'store'])
    ->name('employee_store');



Route::get('/people/employees', [EmployeeController::class, 'index'])
    ->name('employees');

Route::get('/people/employees/{employee}', [EmployeeController::class, 'view'])
    ->name('employee_view');



Route::get('/people/employees/{employee}/edit', [EmployeeController::class, 'edit'])
    ->name('employee_edit');

Route::patch('/people/employees/{employee}', [EmployeeController::class, 'update'])
    ->name('employee_update');



Route::delete('/people/employees/{employee}', [EmployeeController::class, 'archive'])
    ->name('employee_archive');


// HIRING->POST POSITION

Route::get('/hiring', [JobPostingController::class, 'index'])->name('hiring');
Route::post('/jobPostings', [JobPostingController::class, 'store'])->name('jobposting_store');
Route::patch('/jobPostings/{jobPosting}', [JobPostingController::class, 'update'])->name('jobposting_update');
Route::delete('/jobPostings/{jobPosting}', [JobPostingController::class, 'destroy'])->name('jobposting_delete');


// HEALTH INFO->HEALTH RECORDS

// REQUESTS->APPROVAL REQUESTS,APPROVAL ACTIONS
Route::get('/leave-request', [LeaveRequestController::class, 'index'])->name('leave_requests');
Route::post('/leave-request/approve/{uuid}', [LeaveRequestController::class, 'approve_leave_request'])->name('approve_leave_request');
Route::post('/leave-request/reject/{uuid}', [LeaveRequestController::class, 'reject_leave_request'])->name('reject_leave_request');

//SET UP 
// Route::middleware(['auth', 'verified'])->group(function () {
//the user's email should be verified 

Route::get('/assets', [AssetController::class, 'index'])->name('assets');
Route::post('/assets/asset-store', [AssetController::class, 'store'])->name('asset_store');
Route::put('/hrsetup/asset/{asset:uuid}', [AssetController::class, 'update'])->name('asset_update');
Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('asset_delete');

Route::get('/positions', [PositionController::class, 'index'])->name('positions');
Route::post('/hrsetup/position-store', [PositionController::class, 'store'])->name('position_store');
Route::put('/hrsetup/position/{position:uuid}', [PositionController::class, 'update'])->name('position_update');
Route::delete('/hrsetup/positions/{position:uuid}', [PositionController::class, 'destroy'])->name('position_delete');

Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts');
Route::post('/hrsetup/shift-store', [ShiftController::class, 'store'])->name('shift_store');
Route::put('/hrsetup/shift/{shift}', [ShiftController::class, 'update'])->name('shift_update');
Route::delete('/hrsetup/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shift_delete');
Route::post('/shift-schedules', [ShiftScheduleController::class, 'store'])->name('shift_schedules.store');


Route::get('/salarygrades', [SalaryGradeController::class, 'index'])->name('salarygrades');
Route::post('/hrsetup/salarygrade-store', [SalaryGradeController::class, 'store'])->name('salarygrade_store');
Route::put('/hrsetup/salarygrade/{salarygrade}', [SalaryGradeController::class, 'update'])->name('salarygrade_update');
Route::delete('/hrsetup/salarygrade/{salarygrade}', [SalaryGradeController::class, 'destroy'])->name('salarygrade_delete');

Route::get('people/accountability', [AccountabilityController::class, 'index'])->name('accountability');
Route::get('people/201files', [OnboardingController::class, 'index'])->name('files');
Route::get('/reports', fn() => Inertia::render('Reports'))->name('reports');

Route::get('/roles', [RoleController::class, 'index'])->name('roles');

// APPROVAL CHAIN
Route::get('/approvalchains', [ApprovalChainController::class, 'index'])->name('approval_chains');
Route::get('/approvalchains/create', [ApprovalChainController::class, 'create'])->name('approvalchain_create');
Route::post('/approvalchain', [ApprovalChainController::class, 'store'])->name('approvalchain_store');
Route::delete('/approvalchain/{approvalChain}', [ApprovalChainController::class, 'destroy'])->name('approval_chain_destroy');

////////////////////////////////
Route::get('/organizational-chart', [OrganizationalUnitController::class, 'index'])->name('organization_units');
Route::get('/organizational-units/{unit:uuid}', [OrganizationalUnitController::class, 'show'])->name('organizational-units.show');
Route::post('/organizationalchart', [OrganizationalUnitController::class, 'store'])->name('organization_store');
Route::put('/organizationalstructure{unit:uuid}', [OrganizationalUnitController::class, 'update'])->name('organization_update');
Route::delete('/organizationalstructure/{unit:uuid}', [OrganizationalUnitController::class, 'destroy'])->name('organization_delete');
////////////////////////////////

/*
|--------------------------------------------------------------------------
| Offboarding & Asset Clearance
|--------------------------------------------------------------------------
*/
Route::get('people/offboarding', [OffboardingController::class, 'index'])->name('offboarding');
Route::put('/asset-assignments/{assignment}/return', [OffboardingController::class, 'update'])->name('asset_assignments.return');


Route::get('/users', [UserController::class, 'index'])->name('users');
Route::get('/users/create', [UserController::class, 'create'])->name('user_create');
Route::post('/users/store', [UserController::class, 'store'])->name('user_store');
Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user_delete');

// Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])->name('users.roles.update');
// Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');


require __DIR__ . '/settings.php';

// FILES PAGE CONTROLLERS
// Removed middleware(['auth', 'verified']) wrapper

// Removed middleware(['auth']) wrapper
Route::get('/myinfo', [MyInfoController::class, 'index'])->name('myinfo');

Route::get('/myrequests', [MyRequestController::class, 'index'])->name('myrequest')
    ->middleware([RoleBasedAccess::class . ':my_requests,read']);
Route::post('/myrequests/leave', [MyRequestController::class, 'leave_request_store'])->name('leave_request_store');
Route::post('/myrequests/overtime', [MyRequestController::class, 'store_overtime'])->name('store_overtime');
Route::delete('/myrequests/leave/{leave_request}', [MyRequestController::class, 'leave_request_destroy'])->name('leave_request_destroy');

// Update permissions for a specific role (Auth removed)
Route::put('/setup/roles/{role}/permissions', [RolePermissionController::class, 'sync'])
    ->name('roles.permissions.sync');

// SET ACTIVE ORGANIZATION CONTEXT (Auth removed)
// Other routes...
Route::post('/organization/switch/{uuid}', [ActiveOrganizationController::class, 'update'])
    ->name('organization.switch');


require __DIR__ . '/settings.php';
