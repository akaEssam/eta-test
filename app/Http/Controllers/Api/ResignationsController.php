<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Resignation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ResignationsController extends Controller
{
    public function index($page = 0, $limit = 15)
    {
        if (Auth::user()->type == 'employee') {
            $emp          = Employee::where('user_id', '=', \Auth::user()->id)->first();
            $resignations = Resignation::where('created_by', '=', \Auth::user()->creatorId())->where('employee_id', '=', $emp->id)->where('created_at', '>=', '2023-05-01 00:00:00');
        } else {
            # Used for checking if employee related to the team leader, and that the team leader can't approve his own request
            $teamLeader = Employee::where('user_id', auth()->id())->first();
            $employeesIds = Employee::where([
                // 'branch_id' => $teamLeader->branch_id,
                // 'department_id' => $teamLeader->department_id
                'report_to' => $teamLeader->id
            ])->pluck('user_id')->toArray();


            $resignations = Resignation::with('employee')->whereIn('created_by', $employeesIds)->where('type', 'employee')->where('created_at', '>=', '2023-05-01 00:00:00');
        }

        $count = $resignations->count();
        $resignations = $resignations->skip($page * $limit)->take($limit)->get();

        // return response()->json(['data' => $resignations], 200);
        return response()->json([
            'data' => [
                'data' => $resignations,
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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['data' => $validator->getMessageBag()], 400);
        }


        $data = [
            'employee_id' => auth()->id(),
            'created_by' => auth()->id(),
            'type' => auth()->user()->type,
            'description' => $request->description,
        ];

        $resignation = Resignation::create($data);

        return response()->json(['success' => 'Resign Request has been created'], 200);
    }

    public function approve(Request $request)
    {

        $resignation = Resignation::where('id', $request->resign_id)->update(['status' => 1, 'notice_date' => Carbon::now()->addDays(30)->format('Y-m-d')]);

        // $deactivateUser = User::where('id', Resignation::find($request->resign_id)->created_by)->update(['is_active' => 0]);

        return response()->json(['success' => 'Resignation has been approved'], 200);
    }

    public function end(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'resignation_id' => 'required',
            'resignation_date' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->getMessageBag()], 401);
        }

        $update = Resignation::where('id', $request->resignation_id)->update([
            'resignation_date' => $request->resignation_date
        ]);

        if ($update) {
            $deactivateUser = User::where('id', Resignation::find($request->resignation_id)->created_by)->update(['is_active' => 0]);

            return response()->json([
                'status' => 'Success'
            ], 200);
        } else {
            return response()->json([
                'status' => 'Error'
            ], 200);
        }
    }

    public function getResignationsForHR($page = 0, $limit = 15)
    {
        $resegnations = Resignation::with('employee')->where('notice_date', '!=', null)->where('resignation_date', null)->orderBy('notice_date', 'asc')->where('created_at', '>=', '2023-05-01 00:00:00');

        $count = $resegnations->count();

        $resegnations = $resegnations->skip($page * $limit)->take($limit)->get();

        return response()->json(
            [
                'data' => [
                    'data' => $resegnations,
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
            ],
            200
        );

        // return response()->json([
        //     'data' => $resegnations
        // ], 200);
    }
}
