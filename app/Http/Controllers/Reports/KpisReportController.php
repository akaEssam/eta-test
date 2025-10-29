<?php

namespace App\Http\Controllers\Reports;

use App\Exports\CustomReports\General_employeeExport;
use App\Exports\CustomReports\General_income_view;
use App\Exports\CustomReports\General_incomeExport;
use App\Exports\CustomReports\KpisExport;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class KpisReportController extends Controller
{

    public function index(Request $request)
    {
        $branches = Branch::get();
        $branches = FormatData($branches);
        $toHideIds = Employee::whereIn('employee_id', [100, 101, 1, 102, 104, 103, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

        $data = [];

        $employee = new Employee;

        if ($request->has('branch') && !empty($request->branch)) {

            $employee = $employee->where('branch_id', $request->branch);
        }

        if ($request->has('departments') && !is_null($request->departments[0])) {
            $employee = $employee->whereIn('department_id', $request->departments);
        }

        $formate_month_year = date('Y-m-d');
        if ($request->has('date') && !empty($request->date)) {

            $formate_month_year = $request->date;
        }

        $formate_month_year_to = date('Y-m-d');
        if ($request->has('date_to') && !empty($request->date_to)) {

            $formate_month_year_to = $request->date_to;
        }

        $monthPeriod = [
            'start' => $formate_month_year,
            'end' => $formate_month_year_to,
        ];


        $employee = $employee->whereNotIn('user_id', $toHideIds)->get()->map(function ($item) use ($monthPeriod) {
            $tmp = [];
            $dayCost = $item->salary / 30;
            $tmp['id'] = $item->employee_id;
            $tmp['name'] = $item->name;
            $daysCalc = calculateAttendanceDaysForperioud($item->employee_id, $monthPeriod['start'], $monthPeriod['end']);
            $tmp['absentDays'] = $item->is_top_management ? 0 : $daysCalc['absence'];
            $tmp['AttendanceDays'] = $daysCalc['attendance'];
            $hoursFactor = ($item->is_full == 1) ? 8 : 4;
            $tmp['WorkHourse'] = $daysCalc['attendance'] * $hoursFactor;
            $tmp['empRequests'] = $this->getRequests($item->employee_id, $monthPeriod['start'], $monthPeriod['end']);
            $tmp['paidVacations'] = $this->getVacations($item->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'paid');
            $tmp['UnpaidVacations'] = $this->getVacations($item->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'un_paid');
            return $tmp;
        });
        //  dd($employee);
        return view('report.kpis', ['branches' => $branches, 'data' => $employee]);
    }

    public function export(Request $request)
    {
        $date =  $request->year;
        $name = 'KPIS' . date('Y-m-d i:h:s');

        $branch = ($request->has('branch') && !empty($request->branch)) ? $request->branch : null;
        $departments = ($request->has('departments') && !is_null($request->departments[0])) ? $request->departments : null;
        $date = ($request->has('date') && !empty($request->date)) ? $request->date : date('Y-m-d');
        $date_to = ($request->has('date_to') && !empty($request->date_to)) ? $request->date_to : date('Y-m-d');
        $data = Excel::download(new KpisExport($branch, $departments, $date, $date_to), $name . '.xlsx');
        ob_end_clean();
        return $data;
    }


    function getVacations($employee_id, $start, $end, $type)
    {

        $data = Vacation::where('created_by', '=', $employee_id);

        if ($type == "paid") {
            $data = $data->wherenotin('type', [6, 7]);
        } else {
            $data = $data->wherein('type', [6, 7]);
        }

        $data = $data->orderBy('id', 'desc')
            ->whereBetween('date', [$start, $end])
            ->count();
        return $data;
    }

    function getRequests($employee_id, $start, $end)
    {
        return DB::table('employee_permissions_requests')->where(['created_by' => $employee_id])->whereBetween('date', [$start, $end])->count();
    }
}
