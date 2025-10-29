<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GeneralEmployeeController extends Controller
{
    public function getLeaderEmployees(Request $request, $page = 0, $limit = 15)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader || auth()->user()->type != 'employee') {

            $emp = Employee::where('user_id', auth()->id())->first();
            $data = Employee::with('shifts', 'branch', 'department.manager', 'user')
                ->where('report_to', $emp->id);

            $count = $data->count();

            $data = $data->skip($page * $limit)
                ->take($limit)
                ->get()
                ->map(function ($data) {
                    $timeShifts = [];
                    if ($data['work_type'] == 1) {
                        $timeShifts = ['shifts'];
                        $data['work_type'] = "Fixed Hours";
                    } else {
                        $timeShifts = ['from', 'to'];
                        $data['work_type'] = "Dynamic Hours";
                    }
                    $data['id'] = $data->employee_id;

                    $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
                    foreach ($deletedIndexes as $index) {
                        unset($data[$index]);
                    }

                    $data['avatar'] = Storage::url($data->user->avatar) ?? Storage::url('avatar.png');
                    unset($data->user);

                    return $data;
                });
            // return response()->json(['data' => $data], 200);
            return response()->json(
                [
                    'data' => [
                        'data' => $data,
                        'current_page' => 1,
                        'first_page_url' => "",
                        'from' => 1,
                        'next_page_url' => null,
                        'path' => "",
                        'per_page' => "15",
                        'prev_page_url' => null,
                        'to' => 1,
                        'count' => $count
                    ],
                    200
                ]
            );
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 401);
        }
    }
}
