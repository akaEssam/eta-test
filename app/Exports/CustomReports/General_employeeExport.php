<?php

namespace App\Exports\CustomReports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class General_employeeExport implements FromCollection, WithHeadings
{
    private $department;
    private $branch;
    private $date;

    public function __construct($branch, $department, $date)
    {
        $this->branch = $branch;
        $this->department = $department;
        $this->date = $date;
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

        $employee = $employee->whereNotIn('user_id', $toHideIds)->get()->map(function ($item) use ($formate_month_year) {
            $tmp = [];
            $dayCost = $item->salary / 30;
            $tmp['id'] = $item->employee_id;
            $tmp['name'] = $item->name;
            $tmp['salary'] = $item->salary;
            $bonus = round(GetBonus($item->employee_id, $formate_month_year, $item->salary), 2);
            $tmp['bonus'] = $bonus;
            $tmp['overTime'] = $item->is_top_management ? 0 :  round(GetOverTime($item->employee_id, $formate_month_year, $item->salary), 2);
            $tmp['late'] =  $item->is_top_management ? 0 : round(GetLate($item->employee_id, $formate_month_year, $item->salary), 2);
            $tmp['absentDays'] = $item->is_top_management ? 0 :   round(calculateAbsentDaysForMonth($item->employee_id, $formate_month_year) * 2 * $dayCost, 2);
            $tmp['AttendanceDays'] =    30 - calculateAbsentDaysForMonth($item->employee_id, $formate_month_year);
            return $tmp;
        });

        return $employee;
    }


    public function headings(): array
    {
        return [
            "ID",
            "Name",
            "Salary",
            "Bonus",
            "overTime",
            "late",
            "Absence",
            "Attendance Days"
        ];
    }
}
