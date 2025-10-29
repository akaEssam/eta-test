<?php

namespace App\Imports;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class EmployeesImport implements ToCollection, SkipsEmptyRows
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {

        foreach ($collection as $row) {

            if ($collection[0] == $row) {
                continue;
            }
            if ($collection[1] == $row) {
                continue;
            }

            // $checkBranch = Branch::where('name', $row[13])->count();
            // if ($checkBranch == 0) {
            //     continue;
            // }

            // $checkDepartment = Department::where('name', $row[12])->count();
            // if ($checkDepartment == 0) {
            //     continue;
            // }

            // $checkReportTo = User::where('email', $row[14])->count();
            // if ($checkReportTo == 0) {
            //     continue;
            // }

            // DB::beginTransaction();

            $user = User::create(
                [
                    'name' => $row[1] . ' ' . $row[2],
                    'email' => $row[4],
                    'password' => Hash::make("0000"),
                    'gender' => $row[9],
                    'type' => 'employee',
                    'lang' => 'en',
                    'created_by' => auth()->id(),
                ]
            );

            $user->save();
            $user->assignRole('Employee');

            $reportTo = Employee::where('email', $row[14])->first();
            if ($reportTo) {
                $reportToId = $reportTo->id;
            } else {
                $reportToId = 0;
            }

            $employee = Employee::create(
                [
                    'user_id' => $user->id,
                    'name' => $row[1] . ' ' . $row[2],
                    'dob' => $row[10],
                    'gender' => $row[9],
                    'phone' => $row[5],
                    'address' => 'Egypt',
                    'email' => $row[4],
                    'password' => Hash::make("0000"),
                    'employee_id' => $row[0],
                    'branch_id' => Branch::where('name', $row[13])->get()[0]->id,
                    'department_id' => Department::where('name', $row[12])->get()[0]->id,
                    'salary' => $row[15],
                    'created_by' => \Auth::user()->creatorId(),
                    'is_full' => 1,
                    'parttimetype' => 0,
                    'parttimevalue' => 0,
                    'is_top_management' => isset($row[16]) && $row[16] != null ? 1 : 0,
                    'report_to' => $reportToId,
                    'name_ar' => $row[3],
                    'position' => $row[11],
                    'identity' => isset($row[6]) ? $row[6] : (isset($row[7]) ? $row[7] : null),
                    'religion' => $row[8] ?? "",
                ]
            );

            if ($reportToId > 0) {
                $reportToBecomeTeamLeader = Employee::where('id', $reportToId)
                    ->update(['is_teamleader' => 1]);
            }
            // return DB::commit();
        }
    }

    function employeeNumber()
    {
        $latest = Employee::where('created_by', '=', \Auth::user()->creatorId())->latest()->first();
        if (!$latest) {
            return 1;
        }

        return $latest->employee_id + 1;
    }
}
