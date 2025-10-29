<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeRequestsController;
use App\Http\Controllers\Api\GeneralEmployeeController;
use App\Http\Controllers\Api\VacationController;
use App\Http\Controllers\Api\AttendanceEmployeeController;
use App\Http\Controllers\Api\BounsController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\EmployeesController;
use App\Http\Controllers\Api\MeetingsController;
use App\Http\Controllers\Api\NotificationsController;
use App\Http\Controllers\Api\PublicVacationsController;
use App\Http\Controllers\Api\ResignationsController;
use App\Http\Controllers\Api\SalaryOnDemandController;
use App\Http\Controllers\Notifications\firebaseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [AuthController::class, 'login']);
Route::post('resetPassword', [AuthController::class, 'resetPassword']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'getProfile']);
    Route::post('updatePassword', [AuthController::class, 'updatePassword']);
    Route::post('updateUser', [AuthController::class, 'updateUser']);
    Route::get('changeLang/{lang}', [AuthController::class, 'updateLang']);
    Route::post('changeProfile', [AuthController::class, 'editprofileImage']);
    Route::post('Vacations/Accept', [VacationController::class, 'accept']);
    Route::post('Vacations/Reject', [VacationController::class, 'reject']);
    Route::apiResource('Vacations', \Api\VacationController::class);
    Route::get('Vacations/{page?}/{limit?}', [VacationController::class, 'index']);

    Route::get('VacationTypes/list/{page}/{limit}', [VacationController::class, 'getVacationTypes']);
    Route::post('VacationTypes/checkCount', [VacationController::class, 'checkEmployeeVacationInMonth']);
    Route::post('Requests/Accept', [EmployeeRequestsController::class, 'accept']);
    Route::post('Requests/Reject', [EmployeeRequestsController::class, 'reject']);
    Route::apiResource('Requests', \Api\EmployeeRequestsController::class);
    Route::get('Requests/{page}/{limit}', [EmployeeRequestsController::class, 'index']);
    Route::get('MyEmployees/{page}/{limit}', [GeneralEmployeeController::class, 'getLeaderEmployees']);
    Route::get('EmployeesVacations/{page}/{limit}', [VacationController::class, 'getEmployeeVacation']);
    Route::get('EmployeeVacations/{employeeId}/{page}/{limit}', [VacationController::class, 'getSingleEmployeeVacation']);
    Route::get('EmployeesRequests/{page}/{limit}', [EmployeeRequestsController::class, 'getEmployeeRequests']);
    Route::get('EmployeeRequests/{employeeId}/{page?}/{limit?}', [EmployeeRequestsController::class, 'getSingleEmployeeRequests']);

    Route::get('Attendance/list/{page?}/{limit?}', [AttendanceEmployeeController::class, 'list']);
    Route::post('Attendance/checkIn', [AttendanceEmployeeController::class, 'checkIn']);
    Route::post('Attendance/checkout', [AttendanceEmployeeController::class, 'checkOut']);
    Route::apiResource('Bonus', \Api\BounsController::class);
    Route::get('Bonus/{page}/{limit}', [BounsController::class, 'index']);
    Route::get('Bonus/{page?}/{limit?}', [BounsController::class, 'index']);
    Route::apiResource('Discount', \Api\DiscountController::class);
    Route::get('Discount/{page?}/{limit?}', [DiscountController::class, 'index']);
    Route::get('EmployeePayslipReport', \Api\payslipGeneralReportController::class);
    Route::post('store-token', [firebaseController::class, 'storeToken']);
    Route::get('notifications', [NotificationsController::class, 'list']);
    Route::post('notifications', [NotificationsController::class, 'store']);
    Route::post('notifications/read/{id}', [NotificationsController::class, 'markasRead']);

    # SalaryOnDemand
    Route::get('list-salary-on-demand-requests/{page}/{limit}', [SalaryOnDemandController::class, 'index']);
    Route::get('list-team-salary-on-demand-requests/{page}/{limit}', [SalaryOnDemandController::class, 'myTeamRequestsIndex']);
    Route::post('salary-on-demand', [SalaryOnDemandController::class, 'store']);
    Route::post('salary-on-demand/approve', [SalaryOnDemandController::class, 'approveRequest']);
    Route::post('salary-on-demand/decline', [SalaryOnDemandController::class, 'declineRequest']);

    # Resignations
    Route::get('list-resignations/{page}/{limit}', [ResignationsController::class, 'index']);
    Route::post('resign', [ResignationsController::class, 'store']);
    Route::post('resign/approve', [ResignationsController::class, 'approve']);

    # Meetings
    Route::post('meetings-store', [MeetingsController::class, 'store']);
    Route::get('meetings/{page}/{limit}', [MeetingsController::class, 'index']);


    Route::get('get-projects', 'ApiController@getProjects');
    Route::post('add-tracker', 'ApiController@addTracker');
    Route::post('stop-tracker', 'ApiController@stopTracker');
    Route::post('upload-photos', 'ApiController@uploadImage');
    Route::apiResource('Invoice', 'InvoiceApi\Api\InvoiceController');
    Route::apiResource('Plan', 'InvoiceApi\Api\PlanController');
    Route::apiResource('Package', 'InvoiceApi\Api\PackageController');

    Route::get('EmployeeAttendance/{employee_id}/{page?}/{limit?}', [AttendanceEmployeeController::class, 'getEmployeeAttendance']);

    # HR
    Route::get('branches', [EmployeesController::class, 'getBranches']);
    Route::get('departments/{branchId}', [EmployeesController::class, 'getBranchDepartments']);
    Route::get('add-employee-roles', [EmployeesController::class, 'getRoles']);
    Route::post('AddEmployee', [EmployeesController::class, 'store']);
    Route::post('AddEmployeeExcel', [EmployeesController::class, 'storeExcel']);

    # Search Employees
    Route::post('SearchEmployees', [EmployeesController::class, 'searchEmployees']);

    Route::get('BranchManagerEmployees', [EmployeesController::class, 'branchManagerEmployees']);
    Route::get('BranchManagerEmployeesWithSubs', [EmployeesController::class, 'branchManagerEmployeesWithSubs']);

    # Sales Manager
    Route::get('SalesManagerEmployees', [EmployeesController::class, 'salesManagerEmployees']);

    # Operations Manager
    Route::get('OperationsManagerEmployees', [EmployeesController::class, 'operationsManagerEmployees']);

    # Operations Manager
    Route::get('FitnessManagerEmployees', [EmployeesController::class, 'fitnessManagerEmployees']);

    # Get employees and subemployees by type
    Route::get('GetMyEmployees/{type}/{page}/{limit}', [EmployeesController::class, 'GetMyEmployees']);
    Route::get('GetMyEmployeesWithSubs', [EmployeesController::class, 'GetMyEmployeesWithSubs']);

    # HR Resign
    Route::get('getResignationsHR/{page}/{limit}', [ResignationsController::class, 'getResignationsForHR']);
    Route::post('end-resignation', [ResignationsController::class, 'end']);

    # Public Vacations
    Route::get('public-vacations/{page}/{limit}', [PublicVacationsController::class, 'index']);
    Route::post('store-public-vacation', [PublicVacationsController::class, 'store']);
});
