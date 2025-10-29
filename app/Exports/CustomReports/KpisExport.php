<?php

namespace App\Exports\CustomReports;

use App\Http\Controllers\Reports\KpisReportController;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KpisExport implements FromCollection, WithHeadings
{
    private $department;
    private $branch;
    private $date;
    private $date_to;

    public function __construct($branch, $department, $date, $date_to)
    {
        $this->branch = $branch;
        $this->department = $department;
        $this->date = $date;
        $this->date_to = $date_to;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {

        $employee = new Employee();
        $toHideIds = Employee::whereIn('employee_id', [100, 101, 1, 102, 104, 103, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

        if (!is_null($this->branch)) {

            $employee = $employee->where('branch_id', $this->branch);
        }

        if (!is_null($this->department)) {
            $employee = $employee->whereIn('department_id', $this->department);
        }

        $formate_month_year = $this->date;
        $formate_month_year_to = $this->date_to;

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
            $tmp['empRequests'] = resolve(KpisReportController::class)->getRequests($item->employee_id, $monthPeriod['start'], $monthPeriod['end']);
            $tmp['paidVacations'] = resolve(KpisReportController::class)->getVacations($item->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'paid');
            $tmp['UnpaidVacations'] = resolve(KpisReportController::class)->getVacations($item->employee_id, $monthPeriod['start'], $monthPeriod['end'], 'un_paid');
            return $tmp;
        });
        return $employee;
    }


    public function headings(): array
    {
        return [
            "ID",
            "Name",
            "absentDays",
            "AttendanceDays",
            "WorkHourse",
            "empRequests",
            "paidVacations",
            "UnpaidVacations"
        ];
    }
}
