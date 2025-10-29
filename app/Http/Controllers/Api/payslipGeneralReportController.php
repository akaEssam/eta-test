<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\SendResetPasswordEmail;
use App\Models\Employee;
use App\Models\Loan;
use App\Models\PaySlip;
use App\Models\User;
use App\Models\Utility;
use App\Models\Vacation;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class payslipGeneralReportController extends Controller
{

    public function __invoke(Request $request)
    {
        $employee = Employee::where('user_id', auth()->user()->id)->first();



        if ($request->has('date')) {
            $date = $request->date;
        } else {
            $date = date('Y-m-d');
        }

        # Get Loan
        $loan = Loan::where(['employee_id' => auth()->user()->id])
            ->where('accepted_at', '!=', '0000-00-00 00:00:00')
            ->where('status', 1)
            ->whereBetween('accepted_at', [
                $date . ' 00:00:00',
                explode('-', $date)[0] . '-' . explode('-', $date)[1] .
                    '-31 23:59:59'
            ])->get();


        $monthPeriod = GetMonthRangeBasedDate($date);

        $dayCost = $employee->salary / 30;

        $empRequestsCount = $this->getRequests($employee->employee_id, $monthPeriod['start'], $monthPeriod['end']);
        $paidVacations = $this->getVacations($employee->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'paid');
        $UnpaidVacations = $this->getVacations($employee->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'un_paid');
        $absentDays = calculateAbsentDaysForMonth($employee->employee_id, $date) - ($UnpaidVacations + $paidVacations);
        $bonus = GetBonus($employee->id, $date, $employee->salary);
        $discountDays = GetDiscount($employee->id, $date) ?? 0;
        $discountPrice = GetSalaryByDays($discountDays, $employee->salary);
        $overTime = GetOverTime($employee->employee_id, $date, $employee->basic_salary);
        $late = GetLate($employee->employee_id, $date, $employee->basic_salary);

        $commission = 0;
        if ($employee->has_commission == 1) {
            $commission = GetEmployeeCommission($employee->employee_id, $employee->commission_value, $date, $employee->branch_id);
        }

        $tmp = [];
        $tmp['empRequestsCount'] = $empRequestsCount;
        $tmp['paidVacationsCount']  = $paidVacations;
        $tmp['bonus'] = $bonus;
        $tmp['discount_amount'] = $discountPrice;
        $tmp['discount_days'] = $discountDays;
        $tmp['overTime'] = $overTime;
        $tmp['late'] = $late;
        $tmp['absentDays'] = ['days' => $absentDays, 'cost' => intval($absentDays * 2 * $dayCost)];
        $tmp['unpaidDays'] = ['days' => $UnpaidVacations, 'cost' => $UnpaidVacations * $dayCost];
        $tmp['salary'] = $employee->salary;
        $tmp['loan'] = count($loan) > 0 ? $loan[0]->amount : 0;
        $tmp['commission'] = $commission;

        $total = ($employee->salary + $bonus + $overTime + $commission) - ($discountPrice + $late + $tmp['absentDays']['cost'] + $tmp['unpaidDays']['cost']);

        if (count($loan) > 0) {
            $total -= $loan[0]->amount;
        }

        $tmp['total'] = intval($total);

        return response()->json(['data' => $tmp], 200);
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
