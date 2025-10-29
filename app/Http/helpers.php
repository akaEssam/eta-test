<?php

use App\Models\AttendanceEmployee;
use App\Models\BankAccount;
use App\Models\Bouns;
use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountSubType;
use App\Models\ChartOfAccountType;
use App\Models\ChartOfAccountTypeTwo;
use App\Models\CustomJournalSettings;
use App\Models\CustomJournalSettingsTwo;
use App\Models\Department;
use App\Models\Discount;
use App\Models\Employee;
use App\Models\employeePermissionsRequests;
use App\Models\InvoiceApi;
use App\Models\InvoiceApi_downTown;
use App\Models\InvoiceApi_newGiza;
use App\Models\JournalItem;
use App\Models\User;
use App\Models\Utility;
use App\Models\Vacation;
use App\Models\VacationGeneral;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use KMLaravel\GeographicalCalculator\Facade\GeoFacade;
use Geotools\Geotools;
use Geotools\Coordinate\Coordinate;

if (!function_exists('getManagerDepartment')) {
    function getManagerDepartment($id)
    {
        return Department::where('manager_id', $id)->get()->pluck('id')->toArray();
    }
}

if (!function_exists('getManagerDepartmentDetails')) {
    function getManagerDepartmentDetails($id)
    {
        return Department::where('manager_id', $id)->first();
    }
}

if (!function_exists('serachMultiArray')) {
    function serachMultiArray($key, $data)
    {

        $temArray = [];
        foreach ($data as $index => $item) {
            if (in_array($key, $item)) {
                $temArray[] =  $item;
            }
        }
        return $temArray;
    }
}

// Check limit based on limit number .
if (!function_exists('CheckEmployeeRequestsLimit')) {
    function CheckEmployeeRequestsLimit($userId)
    {
        $monthPeriod = GetStartAndEndOfMonthWork();
        $empRequestsCount = DB::table('employee_permissions_requests')->where(['created_by' => $userId])->whereBetween('date', [$monthPeriod['start'], $monthPeriod['end']])->count();

        return ($empRequestsCount >= (int) GetSettings('request_limit')->value) ? false : true;
    }
}

// Check limit based on number hours .
if (!function_exists('CheckEmployeeRequestLimit')) {
    function CheckEmployeeRequestLimit($employee_id, $hour = 0)
    {
        $monthPeriod = GetStartAndEndOfMonthWork();
        $count =  DB::table('employee_permissions_requests')->where(['created_by' => $employee_id])->whereBetween('date', [$monthPeriod['start'], $monthPeriod['end']])->sum('hour_number');
        return (($count + $hour) > 4) ? false : true;
    }
}


if (!function_exists('GetEmployeeRequestperiod')) {
    function GetEmployeeRequestperiod($employee_id = null)
    {
        $employee_id = ($employee_id) ?? GetEmployee(\Auth::user()->id)->employee_id;
        $monthPeriod = GetStartAndEndOfMonthWork();
        $count = DB::table('employee_permissions_requests')->where(['created_by' => $employee_id])->whereBetween('date', [$monthPeriod['start'], $monthPeriod['end']])->sum('hour_number');
        return ((int)$count == 0) ? 4 : 4 - (int)$count;
    }
}


if (!function_exists('GetSettings')) {
    function GetSettings($key)
    {
        return DB::table('settings')->where('name', $key)->first();
    }
}

if (!function_exists('GetStartAndEndOfMonthWork')) {
    function GetStartAndEndOfMonthWork()
    {
        $currentDay = Carbon::now()->day;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $day  = GetSettings('company_start_month')->value;
        $start = $currentDay > $day ? Carbon::createFromDate($currentYear, $currentMonth, $day) : Carbon::createFromDate($currentYear, $currentMonth, $day)->subMonth();
        $end = $currentDay > $day ? Carbon::createFromDate($currentYear, $currentMonth, $day)->subDay()->addMonth() : Carbon::createFromDate($currentYear, $currentMonth, $day)->subDay();
        return  ['start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d')];
    }
}

if (!function_exists('GetBranchesForMenu')) {
    function GetBranchesForMenu()
    {
        return Branch::get()->map(function ($item) {
            if ((\Auth::user()->lang) == 'ar') {
                $item['name'] = $item['name_ar'];
            }
            return $item;
        })->pluck('name', 'id')->toArray();
    }
}

if (!function_exists('FindBranch')) {
    function FindBranch($id)
    {
        return Branch::find($id);
    }
}

if (!function_exists('applyBranch')) {
    function applyBranch()
    {
        return (session()->has('applyBranch')) ? session()->get('applyBranch') : false;
    }
}

if (!function_exists('GetEmployee')) {
    function GetEmployee($userId = null)
    {
        $userId = ($userId) ?? auth()->user()->id;
        return Employee::where('user_id', $userId)->first();
    }
}


if (!function_exists('GetMyEmployeesIds')) {
    function GetMyEmployeesIds($id = null)
    {
        $id = ($id) ?? auth()->user()->id;
        $dep_id = getManagerDepartment($id);
        return Employee::whereIn('department_id', $dep_id)->pluck('employee_id')->toArray();
    }
}


if (!function_exists('GetDiscount')) {
    function GetDiscount($id, $date)
    {
        $dateRang = GetMonthRangeBasedDate($date);
        return Discount::where('employee_id', $id)->whereBetween('created_at', [$dateRang['start'], $dateRang['end']])->get('days')->sum('days');
    }
}


if (!function_exists('GetBonus')) {
    function GetBonus($id, $date, $salary)
    {
        if ($salary == 0) return 0;

        $dateRang = GetMonthRangeBasedDate($date);
        $data =  Bouns::where('employee_id', $id)->whereBetween('created_at', [$dateRang['start'], $dateRang['end']])->pluck('days', 'amount')->toArray();

        $total = 0;
        $dayPrice = $salary / 30;
        foreach ($data as $amount => $days) {
            if ($amount > 0) {
                $total += (int)$amount;
            } elseif ($days > 0) {
                $total += (int)$days * $dayPrice;
            }
        }
        return $total;
    }
}

if (!function_exists('GetOverTime')) {
    function GetOverTime($employeeId, $date, $salary)
    {
        $dateRange = GetMonthRangeBasedDate($date);

        $overtimeHours = DB::table('attendance_employees')
            ->select(DB::raw('SUM(TIME_TO_SEC(overtime)) / 3600 as total_overtime_hours'))
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->value('total_overtime_hours');

        if (is_null($overtimeHours)) {
            return 0;
        }

        $dayPrice = $salary / 30;
        $overtimePay = $overtimeHours * ($dayPrice / 8) * 1.5;

        return $overtimePay;
    }
}


if (!function_exists('GetLate')) {
    function GetLate($employeeId, $date, $salary)
    {
        $dateRange = GetMonthRangeBasedDate($date);

        $lateHours = DB::table('attendance_employees')
            ->select(DB::raw('SUM(TIME_TO_SEC(late)) / 3600 as total_late_hours'))
            ->where('employee_id', $employeeId)
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->value('total_late_hours');

        if (is_null($lateHours)) {
            return 0;
        }

        $dayPrice = $salary / 30;
        $lateHours = $lateHours * ($dayPrice / 8);

        return $lateHours;
    }
}


function calculateAbsentDaysForMonth($employeeId, $month)
{
    $employee = Employee::where('employee_id', $employeeId)->first();
    $user = User::find($employee->user_id);
    $dateRange = GetMonthRangeBasedDate($month);
    $attendanceDays = DB::table('attendance_employees')
        ->where('employee_id', $employeeId)
        ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
        ->count();

    $date = explode('-', $month);

    $offDays = countFridaysInMonth($date[1], $date[0]);

    if ($user->type != 'employee') {
        return intval(30);
    } else {
        return intval((30 - ($attendanceDays + $offDays)));
    }
}

function calculateAttendanceDaysForperioud($employeeId, $startData, $endDate)
{
    $employee = Employee::where('employee_id', $employeeId)->first();
    $user = User::find($employee->user_id);

    $attendanceDays = DB::table('attendance_employees')
        ->where('employee_id', $employeeId)
        ->whereBetween('date', [$startData, $endDate])
        ->count();


    $offDays = count_fridays_between_dates($startData, $endDate);
    $days = intval(count_days_between_dates($startData, $endDate));
    if ($user->type != 'employee') {
        return ['absence' => 0, 'attendance' => ($attendanceDays + $offDays)];
    } else {
        return ['absence' => intval(($days - ($attendanceDays + $offDays))), 'attendance' => ($attendanceDays + $offDays)];
    }
}

function count_fridays_between_dates($start_date, $end_date)
{
    $start = strtotime($start_date);
    $end = strtotime($end_date);
    $count = 0;

    // Loop through each day and check if it's a Friday
    while ($start <= $end) {
        if (date('l', $start) == 'Friday') {
            $count++;
        }
        $start = strtotime('+1 day', $start);
    }

    return $count;
}

function count_days_between_dates($start_date, $end_date)
{
    $start = strtotime($start_date);
    $end = strtotime($end_date);

    // Calculate the difference in seconds between the two dates
    $diff = abs($end - $start);

    // Convert the difference to days
    $days = floor($diff / (60 * 60 * 24));

    return $days;
}


function calculateOvertimeHoursForMonth($employeeId, $month)
{
    // Use Laravel's query builder to query the attendance_employees table

}

if (!function_exists('GetMonthRangeBasedDate')) {
    function GetMonthRangeBasedDate($date)
    {
        $formate_month_year = explode('-', $date);
        $monthRang  = GetStartAndEndOfMonthWork();
        $startMonth = explode('-', $monthRang['start']);
        $endMonth   = explode('-', $monthRang['end']);

        $endDate   =  $formate_month_year[0] . '-' . $formate_month_year[1] . '-' . end($endMonth);

        $startDate = Carbon::createFromDate($formate_month_year[0],  $formate_month_year[1])->subMonth()->format('Y-m') . '-' . $startMonth[2];

        return ['start' => $startDate, 'end' => $endDate];
    }
}

if (!function_exists('GetSalaryByDays')) {
    function GetSalaryByDays($days, $salary)
    {
        if ($salary == 0) return 0;

        $dayPrice = $salary / 30;
        return (int)$days * $dayPrice;
    }
}

if (!function_exists('FormatData')) {
    function FormatData($data)
    {
        $temp = [];
        foreach ($data as $key => $value) {
            $temp[$value->id] = $value->name;
        }
        return $temp;
    }
}



if (!function_exists('CalculateDeprecation')) {

    function CalculateDeprecation($purchase_date, $year, $amount, $percentage)
    {

        $date1 = (int)Carbon::parse($purchase_date)->format('Y');
        $date2 = (int)$year;


        if ($date1 < $date2 && ($date2 - $date1) > 1) {
            $differenceInYears = $date2 - $date1;
            return (($differenceInYears - 1) * $amount * ($percentage / 100));
        } else {
            return 0;
        }
    }
}


if (!function_exists('checkEmployeeAttendance')) {

    function checkEmployeeAttendance($employee_id)
    {
        $date = date("Y-m-d");
        $attendance = AttendanceEmployee::where(['employee_id' => $employee_id, 'date' =>  $date])->first();
        $data = ['check_in' => false, 'check_out' => false, 'check_in_time' => '', 'check_out_time' => ''];
        if ($attendance) {
            $data['check_in'] = true;
            $data['check_in_time'] = $date . ' ' . date('H:i:s', (strtotime($attendance->clock_in) + 60 * 60));
        }

        if ($attendance && !is_null($attendance->clock_out)) {
            $data['check_out'] = true;
            $data['check_out_time'] = $attendance->clock_out ? $date . ' ' . date('H:i:s', (strtotime($attendance->clock_out) + 60 * 60)) : '';
        }

        return $data;
    }
}


if (!function_exists('GetUserBasicData')) {
    function GetUserBasicData($data, $user_id)
    {
        return User::where('id', $user_id)->get($data)->first();
    }
}

if (!function_exists('GetEmployeeCommission')) {
    function GetEmployeeCommission($employee_id, $commission_value, $formate_month_year, $branch_id)
    {
        $startOfMonth = date('Y-m-d', strtotime($formate_month_year));
        $endOfMonth = Carbon::parse(date('Y-m-d', strtotime($formate_month_year)))->endOfMonth()->format('Y-m-d');
        $total = 0;
        switch ($branch_id) {
            case 1: // arkan
                $total = InvoiceApi::where('bill_creatorid', $employee_id)->whereBetween('bill_created', [$startOfMonth, $endOfMonth])->get()->sum('bill_subtotal');
                break;

            case 2: // giza
                $total = InvoiceApi_newGiza::where('bill_creatorid', $employee_id)->whereBetween('bill_created', [$startOfMonth, $endOfMonth])->sum('bill_subtotal');
                break;

            case 3: // down
                $total = InvoiceApi_downTown::where('bill_creatorid', $employee_id)->whereBetween('bill_created', [$startOfMonth, $endOfMonth])->sum('bill_subtotal');
                break;
        }

        return ($total - ($total * ($commission_value / 100)));
    }
}

if (!function_exists('GetBranchData')) {
    function GetBranchData()
    {
        $branch = null;

        if (request()->filled('branch')) {
            $branchName = request()->input('branch');

            $branches = ['arkan' => 1, 'giza' => 2, 'downtwon' => 3];

            $branch = $branches[$branchName] ?? null;
        }
        return $branch;
    }
}


if (!function_exists('FormatLoginData')) {
    function FormatLoginData($data)
    {

        if (!is_null(GetEmployee($data->id))) {

            $joinData = getMonthsDiffFromGivenDate(GetEmployee($data->id)->company_doj);
            $preparation_period = ($joinData >= 3) ? false : true;
        }

        $removedArray = ["email_verified_at", "password", "created_by", "default_pipeline", "remember_token", "delete_status", "created_at", "updated_at", "messenger_color", "dark_mode", "is_teamleader"];
        $temp = [];

        foreach ($data->getAttributes() as $key => $value) {
            if (!in_array($key, $removedArray)) {
                $temp[$key] = $value;
            }
        }
        if (!is_null(GetEmployee($data->id))) {
            $temp['employee_id'] = GetEmployee($data->id)->employee_id;
            $temp['preparation_period'] = $preparation_period;
            $temp['is_top_management'] = GetEmployee($data->id)->is_top_management;

            $temp['is_teamleader'] = GetEmployee($data->id)->is_teamleader;

            switch ($data->type) {
                case 'accountant':
                    $temp['user_type'] = 2;
                    break;
                case 'Team Leader':
                    $temp['user_type'] = 3;
                    break;
                case 'Hr manager':
                    $temp['user_type'] = 4;
                    break;
                case 'Branch Manager':
                    $temp['user_type'] = 5;
                    break;
                case 'employee':
                    # Employee
                    $temp['user_type'] = 1;
                    break;
            }
        }

        # Get User Current Location and BRanch location
        $branch = Branch::where('id', GetEmployee(auth()->id())->branch_id)->first();
        if ($branch && request()->has('latitude') && request()->has('longitude') && $branch->longitude && $branch->latitude) {
            $isInArea = GeoFacade::setPoint([$branch->latitude, $branch->longitude])
                ->setOptions(['units' => ['km']])
                // diameter in kilo meter
                // ->setDiameter(1)
                // point to check, do not insert more than one point here.
                ->setPoint([request('latitude'), request('longitude')])
                ->getDistance();

            // the result is true or false
            if ($isInArea['1-2']['km'] < 3) {
                $temp['loggedInFromBranch'] = true;
            } else {
                $temp['loggedInFromBranch'] = false;
            }
        } else {
            $temp['loggedInFromBranch'] = false;
        }

        $monthStartDay = Utility::settings()['company_start_month'];
        $sendRequestDate = Carbon::createFromFormat('d', $monthStartDay)->addDays(15);

        $diff = $sendRequestDate->diffInDays(now());

        if ($diff < 15) {
            $temp['half_month'] = false;
        } else {
            $temp['half_month'] = true;
        }

        $userData = Employee::where('user_id', $data->id)->first();
        if ($userData->is_teamleader == 1) {
            $temp['type'] = 'Team Leader';
        } else {
            $temp['type'] = $data->type;
        }

        return $temp;
    }
}



if (!function_exists('getMonthsDiffFromGivenDate')) {
    function getMonthsDiffFromGivenDate($givenDate)
    {
        $currentDate = Carbon::now();
        $givenDate = Carbon::parse($givenDate);

        return $currentDate->diffInMonths($givenDate);
    }
}


if (!function_exists('getMonthsDiffFromStartYear')) {
    function getMonthsDiffFromStartYear($givenDate)
    {
        $currentDate = Carbon::now()->startOfYear();
        $givenDate = Carbon::parse($givenDate);
        return $currentDate->diffInMonths($givenDate);
    }
}

if (!function_exists('getEmployeeVacationsStatistics')) {
    function getEmployeeVacationsStatistics($employee_id, $vacation_type, $join_date = null)
    {
        $beginningOfYear = Carbon::now()->startOfYear()->format('Y-m-d');
        $endOfYear = Carbon::now()->endOfYear()->format('Y-m-d');

        $vactionTypes = [$vacation_type];
        $publicHolidays = 0;
        if ($vacation_type == 1) {
            $vactionTypes = [$vacation_type, 2];
            $publicHolidays = getPublicHolidays();
        }

        $taken =  Vacation::where(['created_by' => $employee_id])->whereIn('type', $vactionTypes)->whereBetween('date', [$beginningOfYear, $endOfYear])->where('status', 1)->count();
        $vacation_details = getVacationDetails($vacation_type, $join_date);



        $reset = ($vacation_details['count'] - $taken) + $publicHolidays;
        $actual = $vacation_details['count'] + $publicHolidays;

        if ($vacation_type == 2) {
            $reset = 'Up To ' . ($vacation_details['count'] - $taken);
            $actual = 'Up To ' . $vacation_details['count'];
        }

        return ['taken' => $taken, 'reset' => $reset, 'Actual' => $actual, 'rules' => $vacation_details['rules']];
    }
}

if (!function_exists('getVacationDetails')) {
    function getVacationDetails($type, $join_date = null)
    {
        $joinMonths =  getMonthsDiffFromGivenDate($join_date);
        $diffrenceFromStratOfYear = getMonthsDiffFromStartYear($join_date);

        $count = 0;
        $tmp = [];
        switch ($type) {
            case 1:
                if ($joinMonths >= 12) {
                    $count = 21;
                    $tmp[] = ['count' => $count, 'rules' => ['attachment' => false, 'max_in_month' => 5]];
                } else {
                    $count = (12 - $diffrenceFromStratOfYear) * 2;
                    $count =  ($count > 21) ? 21 : $count;
                    $tmp[] = ['count' => $count, 'rules' => ['attachment' => false, 'max_in_month' => 5]];
                }
                break;

            case 2:
                $count = 6;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => false]];
                break;

            case 3:
                $count = 30;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => true]];
                break;

            case 4:
                $count = 14;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => false]];
                break;

            case 5:
                $count = (GetEmployee(Auth()->user()->id)->gender == 'Male') ? 1 : 30;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => false]];
                break;

            case 6:
                $count = 20;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => false]];
                break;

            case 7:
                $count = null;
                $tmp[] = ['count' => $count, 'rules' => ['attachment' => true]];
                break;

            default:
                $tmp[] = ['count' => 0, 'rules' => ['attachment' => false]];
        }
        return array_shift($tmp);
    }
}

if (!function_exists('CheckEmployeeVacationCount')) {
    function CheckEmployeeVacationCount($type, $employee_id)
    {
        $monthPeriod = GetStartAndEndOfMonthWork();
        return Vacation::where(['created_by' => $employee_id, 'type' => $type])->whereBetween('date', [$monthPeriod['start'], $monthPeriod['end']])->count();
    }
}


if (!function_exists('getPublicHolidays')) {
    function getPublicHolidays()
    {
        $start = Carbon::now()->startOfYear()->format('Y-m-d');
        $end = Carbon::now()->endOfYear()->format('Y-m-d');

        $data = VacationGeneral::whereBetween('created_at', [$start, $end])->sum('days');
        return (int) $data;
    }
}

if (!function_exists('countFridaysInMonth')) {
    function countFridaysInMonth($month, $year)
    {
        $num_fridays = 0;
        $first_day = Carbon::createFromDate($year, $month, 1);
        $last_day = Carbon::createFromDate($year, $month, 1)->lastOfMonth();

        for ($i = $first_day; $i <= $last_day; $i->addDay()) {
            if ($i->isFriday()) {
                $num_fridays++;
            }
        }
        return $num_fridays;
    }
}

if (!function_exists('lgoApiStatistics')) {
    function lgoApiStatistics($title, $branch, $status = 1)
    {
        $op =  DB::table('api_useage_statistics')->insert(['title' => $title, 'branch' => $branch, 'status' => $status]);
        return ($op) ? true : false;
    }
}



if (!function_exists('setApiStatistics')) {
    function setApiStatistics($title, $branch, $status)
    {
        return  DB::table('api_useage_statistics')->where(['title' => $title, 'branch' => $branch, 'status' => $status])->count();
    }
}

if (!function_exists('checkIfBranchLogin')) {
    function checkIfBranchLogin()
    {
        # Get User Current Location and BRanch location
        $branch = Branch::where('id', GetEmployee(auth()->id())->branch_id)->first();

        if ($branch) {
            $isInArea = GeoFacade::setMainPoint([$branch->latitude, $branch->longitude])
                // diameter in kilo meter
                ->setDiameter(3)
                // point to check, do not insert more than one point here.
                ->setPoint([request('longitude'), request('latitude')])
                ->isInArea();
            // the result is true or false

            if ($isInArea) {
                return 1;
            } else {
                return 0;
            }
        }
    }
}


if (!function_exists('faker')) {
    function faker()
    {
        $data = [
            'Metal Works',
            'Glasses & Mirrors Works',
            'Ironing Works',
            'Electricity Works',
            'Sanitary Works ',
            'Mechanical Works',
            'Air-condition Works',
            'Other Works',
            'Non-Current Assets',
            'Investment Property',
            'Goodwill',
            'Non-Current Receivables',
            'Other Non-Current Assets',
            'Deferred Tax Assets'
        ];

        foreach ($data as $item) {
            $op =  DB::table('chart_of_account_last_sub_types')->insert(['name' => $item, 'type' => 1]);
        }
    }
}

if (!function_exists('getFromToDatesJournalsLimitation')) {
    function getFromToDatesJournalsLimitation()
    {
        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date('Y-m-t');
        $lastDayPlusFour = date('Y-m-d', strtotime($lastDayOfMonth . '+4 days'));

        return array(
            'from' => $firstDayOfMonth,
            'to' => $lastDayPlusFour
        );
    }
}

if (!function_exists('getCustomJournalSettingsDate')) {
    function getCustomJournalSettingsDate()
    {
        if (request()->input('main_type') == 2) {
            return  CustomJournalSettingsTwo::where(['user_id' => auth()->user()->id, 'status' => 1])->get(['from', 'count'])->toArray();
        } else {
            return  CustomJournalSettings::where(['user_id' => auth()->user()->id, 'status' => 1])->get(['from', 'count'])->toArray();
        }
    }
}

if (!function_exists('getChartsOfAccountType')) {
    function getChartsOfAccountType()
    {
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            return ChartOfAccountTypeTwo::with('getSubTypes.childTypes.getChartsOfAccounts')->get();
        }
        return ChartOfAccountType::with('getSubTypes.childTypes.getChartsOfAccounts')->get();
    }
}

// if (!function_exists('getChartsOfAccountSubType')) {
//     function getChartsOfAccountSubType($type)
//      {
//         return ChartOfAccountSubType::where('type',$type)->pluck('name','id')->toArray();
//      }
// }


if (!function_exists('getStartAndEndOfMonth')) {
    function getStartAndEndOfMonth($givenDate)
    {
        $monthDate = \Carbon\Carbon::parse($givenDate['from'] . '-01');
        $endDate = $monthDate->endOfMonth();
        return array($givenDate['from'] . '-01', $endDate->format('Y-m-d'));
    }
}

if (!function_exists('getBankBranch')) {
    function getBankBranch($bank_id)
    {
        return  BankAccount::find($bank_id)->branch_id;
    }
}

if (!function_exists('getYearStartAndEndDates')) {

    function getYearStartAndEndDates($year)
    {
        $start = date_create_from_format('Y-m-d', $year . '-01-01');
        $end = date_create_from_format('Y-m-d', $year . '-12-31');
        return array('start' => date_format($start, 'Y-m-d'), 'end' => date_format($end, 'Y-m-d'));
    }
}


if (!function_exists('getTrialBalanceForPreviousYear')) {

    function getTrialBalanceForPreviousYear($chart_of_accounts_id, $year, $endDate = null)
    {
        $date = getYearStartAndEndDates($year - 1);
        $start = $date['start'];
        $end =  ($endDate) ?? $date['end'];

        $journalItem = JournalItem::select('chart_of_accounts.id', 'chart_of_accounts.name', \DB::raw('sum(credit) as totalCredit'), \DB::raw('sum(debit) as totalDebit'), \DB::raw('sum(credit) - sum(debit) as netAmount'));
        $journalItem->leftjoin('journal_entries', 'journal_entries.id', 'journal_items.journal');
        $journalItem->leftjoin('chart_of_accounts', 'journal_items.account', 'chart_of_accounts.id');
        $journalItem->whereIn('chart_of_accounts.type', [1, 2, 5, 6]);
        $journalItem->where('journal_items.created_at', '>=', $start);
        $journalItem->where('journal_items.created_at', '<=', $end);
        $journalItem->where('chart_of_accounts.id', $chart_of_accounts_id);

        if (applyBranch()) {
            $journalItems = $journalItem->where('journal_entries.branch_id', applyBranch());
        }

        $journalItems = $journalItem->where('journal_entries.status', 1);

        $journalItem->groupBy('account');
        $data =    $journalItem->get()->toArray();


        if (count($data)) {
            return $data[0];
        } else {
            return [
                "netAmount" => 0,
                "totalDebit" => 0,
                "totalCredit" => 0
            ];
        }
    }
}

if (!function_exists('getChartsOfAccountId')) {
    function getChartsOfAccountId($sourceId)
    {
        return ChartOfAccount::where('source_id', $sourceId)->get()->first()?->id ?? null;
    }
}

if (!function_exists('CheckUserBranchDistance')) {
    function CheckUserBranchDistance($userCoord)
    {
        # Get User Current Location and BRanch location
        $branch = Branch::where('id', GetEmployee(auth()->id())->branch_id)->first();

        if ($branch) {
            $distance = GeoFacade::setPoint([$branch->latitude, $branch->longitude])
                ->setPoint($userCoord)
                ->setOptions(['units' => ['m']])
                ->getDistance();

            if ((int)$distance['1-2']['m'] <= 200) {
                return 1;
            } else {
                return 0;
            }
        }
    }
}
