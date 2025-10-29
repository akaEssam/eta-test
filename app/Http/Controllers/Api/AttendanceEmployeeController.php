<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceEmployee;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\IpRestrict;
use App\Models\User;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Constraint\IsTrue;

class AttendanceEmployeeController
{
    public function list(Request $request, $page = 0, $limit = 15)
    {
        $monthCompanyDetails = GetStartAndEndOfMonthWork();
        $toHideIds = Employee::whereIn('employee_id', [102, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();
        $attendance = AttendanceEmployee::where('created_by', \Auth::user()->id)->whereNotIn('created_by', $toHideIds)->whereBetween('date', [$monthCompanyDetails['start'], $monthCompanyDetails['end']]);

        $count = $attendance->count();
        // $attendance = $attendance->paginate(15)->through()
        $attendance = $attendance->skip($page * $limit)->take($limit)->get()->map(function ($attendData) {
            $attendData->clock_in = date('H:i:s', (strtotime($attendData->clock_in) + 60 * 60));

            if ($attendData->clock_out) {
                $attendData->clock_out = date('H:i:s', (strtotime($attendData->clock_out) + 60 * 60));
            }
            return $attendData;
        });

        // return response()->json(['data' => $attendance], 200);
        return response()->json([
            'data' => [
                'data' => $attendance,
                'current_page' => 1,
                'first_page_url' => "",
                'from' => 1,
                'next_page_url' => null,
                'path' => "",
                'per_page' => "15",
                'prev_page_url' => null,
                'to' => 1,
                'count' => $count
            ]
        ], 200);
    }

    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'longitude' => 'nullable',
            'latitude' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 401);
        }

        if ($request->has('longitude') && $request->has('latitude')) {
            // $checkBranchLogin = checkIfBranchLogin();
            $checkBranchLogin = CheckUserBranchDistance([$request->latitude, $request->longitude]);
            if (!$checkBranchLogin) {
                return response()->json(['errors' => __('not in branch')]);
            }
        }


        $date = date("Y-m-d");
        $clock_in = date("H:i:s");

        $employee_id = (int)GetEmployee()->employee_id;

        $attendance = AttendanceEmployee::where(['employee_id' => $employee_id, 'date' =>  $date])->get()->toArray();

        if ($attendance) {
            return response()->json(['errors' => __('Employee Attendance Already Created.')], 200);
        } else {
            $employeeAttendance                = new AttendanceEmployee();
            $employeeAttendance->employee_id   = $employee_id;
            $employeeAttendance->date          = $date;
            $employeeAttendance->status        = 'Present';
            $employeeAttendance->clock_in      = $clock_in;
            $employeeAttendance->created_by   = \Auth::user()->id;
            $employeeAttendance->save();

            return response()->json(['success' =>  __('Employee attendance successfully created.')], 200);
        }
    }

    public function checkOut(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'longitude' => 'nullable',
            'latitude' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 401);
        }

        if ($request->has('longitude') && $request->has('latitude')) {
            // $checkBranchLogin = checkIfBranchLogin();
            $checkBranchLogin = CheckUserBranchDistance([$request->latitude, $request->longitude]);
            if (!$checkBranchLogin) {
                return response()->json(['errors' => __('not in branch')]);
            }
        }

        $current_time = \Carbon\Carbon::now();

        $workingHours  = (int)Utility::getValByName('work_hour');


        // $endTime    = Utility::getValByName('company_end_time');


        $employee_id = (int)GetEmployee()->employee_id;

        $attendance = AttendanceEmployee::where(['employee_id' => $employee_id, 'date' =>  $current_time->format('Y-m-d')])->first();

        if ($attendance && is_null($attendance->clock_out)) {

            $totalWorkTime = strtotime($current_time) - strtotime($attendance->created_at);

            $workingInSeconds = $workingHours * 60 * 60;
            $result = ($workingInSeconds - $totalWorkTime);

            if ($result == 0) {
                $totalLateSeconds = 0;
                $totalEarlyLeavingSeconds = 0;
                $totalOvertimeSeconds = 0;
            } elseif ($result > 0) {
                $totalLateSeconds = $result;
                $totalEarlyLeavingSeconds = 0;
                $totalOvertimeSeconds = 0;
            } else {
                $totalLateSeconds = 0;
                $totalEarlyLeavingSeconds = 0;


                $interval = \Carbon\Carbon::parse($attendance->created_at)->addHours($workingHours);

                $totalOvertimeSeconds = $current_time->diffInSeconds($interval);
            }


            // $totalLateSeconds = strtotime($attendance->clock_in) - strtotime($date . $clock_out);

            $hours = floor($totalLateSeconds / 3600);
            $mins  = floor($totalLateSeconds / 60 % 60);
            $secs  = floor($totalLateSeconds % 60);
            $late  = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);

            //early Leaving
            // $totalEarlyLeavingSeconds = strtotime($date . $endTime) - strtotime($clock_out);
            $hours                    = floor($totalEarlyLeavingSeconds / 3600);
            $mins                     = floor($totalEarlyLeavingSeconds / 60 % 60);
            $secs                     = floor($totalEarlyLeavingSeconds % 60);
            $earlyLeaving             = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);


            // if(strtotime($clock_out) > strtotime($date . $endTime))
            // {
            //Overtime
            // $totalOvertimeSeconds = strtotime($clock_out) - strtotime($date . $endTime);
            $hours                = floor($totalOvertimeSeconds / 3600);
            $mins                 = floor($totalOvertimeSeconds / 60 % 60);
            $secs                 = floor($totalOvertimeSeconds % 60);
            $overtime             = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
            // }
            // else
            // {
            //     $overtime = '00:00:00';
            // }

            $op =  AttendanceEmployee::where('id', $attendance->id)->update(['clock_out' => $current_time->format('H:i:s'), 'late' => $late, 'early_leaving' => $earlyLeaving, 'overtime' => $overtime]);

            if ($op) return response()->json(['success' =>  __('Your Checkout successfully created.')], 200);
            else return response()->json(['errors' => __("You Can't Checkout .")], 200);;
        } else {
            return response()->json(['errors' => __("You Can't Checkout .")], 200);
        }
    }

    public function getEmployeeAttendance($employeeId, $page = 0, $limit = 15)
    {
        $attendance = AttendanceEmployee::with(['employee' => function ($q) {
            $q->select('employee_id', 'name');
        }])
            ->where('employee_id', $employeeId)->orderByDesc('id')
            ->skip($limit * $page)
            ->take($limit)
            ->get();

        return response()->json([
            'data' => $attendance,
            'current_page' => 1,
            'first_page_url' => "",
            'from' => 1,
            'next_page_url' => null,
            'path' => "",
            'per_page' => "15",
            'prev_page_url' => null,
            'to' => 1
        ], 200);
    }
}
