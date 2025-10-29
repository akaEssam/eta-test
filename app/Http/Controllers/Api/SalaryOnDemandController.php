<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Loan;
use App\Models\SalaryOnDemand;
use App\Models\User;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SalaryOnDemandController extends Controller
{
    public function index($page = 0, $limit = 15)
    {


        $requests = Loan::where('employee_id', auth()->id())->where('created_at', '>=', '2023-05-01 00:00:00')->where('type', auth()->user()->type)->with('employee')->orderBy('id', 'desc');

        $count = $requests->count();

        $requests = $requests->skip($page * $limit)->take($limit)->get()->map(function ($request) {
            if ($request['accepted_by'] > 0) {
                $request['status'] = ($request['status'] == 0) ? __('Declined') : __('Approved');
            } else $request['status'] =  __('Pending');

            $remove = ['loan_options', 'title', 'start_date', 'end_date', 'reason', 'created_at', 'updated_at', 'created_by', 'loan_option'];

            foreach ($remove as $key) {
                unset($request[$key]);
            }
            return $request;
        });

        // return response()->json(['data' => $requests], 200);
        return response()->json([
            'data' => [
                'data' => $requests,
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

    public function myTeamRequestsIndex($page = 0, $limit = 15)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader) {
            $teamLeader = Employee::firstWhere('id', auth()->user()->id);
            $employeesTypeIds = User::where('type', 'employee')->pluck('id')->toArray();
            $employeesIds = Employee::where([
                // 'branch_id' => $teamLeader->branch_id,
                // 'department_id' => $teamLeader->department_id,
                'report_to' => auth()->user()->id
            ])->whereIn('user_id', $employeesTypeIds)->pluck('user_id')->toArray();
            // $requests = SalaryOnDemand::with('employee')->whereIn('employee_id', $employeesIds)->get();
            $requests = Loan::with('employee')->whereIn('employee_id', $employeesIds)->where('created_at', '>=', '2023-05-01 00:00:00');
            $count = $requests->count();
            $requests = $requests->skip($page * $limit)->take($limit)->get();
        }
        // return response()->json(['data' => $requests], 200);
        return response()->json([
            'data' => [
                'data' => $requests,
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
        # Check if request added before
        $exist = Loan::where('employee_id', auth()->id())->where('status', 2)->count();

        if ($exist) {
            return response()->json(['errors' => "Already have a pending request"], 401);
        }


        $monthStartDay = Utility::settings()['company_start_month'];
        $sendRequestDate = Carbon::createFromFormat('d', $monthStartDay)->addDays(15);

        $diff = $sendRequestDate->diffInDays(now());

        if ($diff < 15) {
            $messages = [
                'day' => [__('Salary on demand can be requested starting from day 15 of the month')],
            ];
            return response()->json(['errors' => $messages], 401);
        }

        $employeeCurrentSalary = Employee::firstWhere('user_id', auth()->user()->id)->salary;

        $validator = Validator::make($request->all(), [
            'amount' => 'numeric|max:' . ($employeeCurrentSalary * 0.5)
        ]);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 401);
        }

        $data = $validator->validated();
        $data['employee_id'] = auth()->user()->id;
        $data['type'] = auth()->user()->type;
        $data['accepted_by'] = null;
        $data['accepted_at'] = null;
        $data['status'] = 2;
        $data['created_by'] = auth()->id();


        // $request = SalaryOnDemand::create($data);
        $request = Loan::create($data);


        return response()->json(['success' => 'Salary Request has been created'], 200);
    }

    public function approveRequest(Request $request)
    {
        # Used for checking if employee related to the team leader, and that the team leader can't approve his own request
        // $requestData = SalaryOnDemand::find($request->request_id);
        $requestData = Loan::find($request->request_id);
        $teamLeader = Employee::firstWhere('id', auth()->user()->id);
        $employeesIds = Employee::where([
            // 'branch_id' => $teamLeader->branch_id,
            // 'department_id' => $teamLeader->department_id,
            'report_to' => auth()->user()->id
        ])->pluck('user_id')->toArray();


        if ($requestData->employee_id != auth()->id() && in_array($requestData->employee_id, $employeesIds)) {
            // $approved = SalaryOnDemand::where('id', $request->request_id)->update([
            //     'status' => 1,
            //     'accepted_by' => auth()->id(),
            //     'accepted_at' => date('Y-m-d H:i:s'),
            // ]);
            $approved = Loan::where('id', $request->request_id)->update([
                'status' => 1,
                'accepted_by' => auth()->id(),
                'accepted_at' => date('Y-m-d H:i:s'),
            ]);

            if ($approved) {
                return response()->json(['success' => 'Salary Request has been approved'], 200);
            }
        } else {
            return response()->json(['errors' => __('Permission denied.')], 200);
        }
    }

    public function declineRequest(Request $request)
    {
        # Used for checking if employee related to the team leader, and that the team leader can't approve his own request
        // $requestData = SalaryOnDemand::find($request->request_id);
        $requestData = Loan::find($request->request_id);
        $teamLeader = Employee::firstWhere('id', auth()->user()->id);
        $employeesIds = Employee::where([
            // 'branch_id' => $teamLeader->branch_id,
            // 'department_id' => $teamLeader->department_id,
            'report_to' => auth()->user()->id
        ])->pluck('user_id')->toArray();

        if ($requestData->employee_id != auth()->id() && in_array($requestData->employee_id, $employeesIds)) {
            // $decline = SalaryOnDemand::where('id', $request->request_id)->update([
            //     'status' => 0,
            //     'accepted_by' => auth()->id(),
            //     'accepted_at' => date('Y-m-d H:i:s'),
            // ]);
            $decline = Loan::where('id', $request->request_id)->update([
                'status' => 0,
                'accepted_by' => auth()->id(),
                'accepted_at' => date('Y-m-d H:i:s'),
            ]);

            if ($decline) {
                return response()->json(['success' => 'Salary Request has been declined'], 200);
            }
        } else {
            return response()->json(['errors' => __('Permission denied.')], 200);
        }
    }
}
