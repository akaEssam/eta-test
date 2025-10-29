<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\employeePermissionsRequests;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeRequestsController extends Controller
{

    public function index(Request $request, $page = 0, $limit = 15)
    {
        $data = employeePermissionsRequests::where('created_by', '=', GetEmployee(\Auth::user()->id)->employee_id)->orderBy('id', 'desc')->select(['id', 'occasion', 'date', 'end_date', 'approved_by', 'status', 'hour_number'])->where('date', '>=', '2023-05-01');

        if ($request->has('status')) {
            switch ($request->status) {
                case 0:
                    $data = $data->where('approved_by', 0);
                    break;

                case 1:
                    $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 1]);
                    break;

                case 2:
                    $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 0]);
                    break;
            }
        }

        $count = $data->count();
        $data = $data->skip($page * $limit)->take($limit)->get()->map(function ($items) {
            if ($items['approved_by'] > 0) {
                $items['status'] = ($items['status'] == 0) ? __('Declined') : __('Approved');
            } else $items['status'] =  __('Pending');
            return $items;
        });

        return response()->json([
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
            ]
        ], 200);
        // return response()->json(['data' => $data], 200);
        // } else {
        //     return $this->json(['errors' => 'Denied To Acces Content'], 401);
        // }
    }

    public function store(Request $request)
    {


        if (!CheckEmployeeRequestLimit(GetEmployee(\Auth::user()->id)->employee_id, $request->hour_number)) {
            return response()->json(['errors' => 'You have exceeded the number of requests allowed']);
        }

        $validator = \Validator::make(
            $request->all(),
            [
                'date' => 'required|date|after_or_equal:today',
                'date_to' => 'nullable|date|after_or_equal:date',
                'occasion' => 'nullable',
                'hour_number' => 'required',
                'time' => 'required'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 200);
        }

        // $request = employeePermissionsRequests::where('created_by', GetEmployee(\Auth::user()->id)->employee_id)->where('status', '!=', 0)->count();
        // if ($request > 0) {
        //     return response()->json(['errors' => __('You have another request')], 200);
        // }

        $Vacation = new employeePermissionsRequests();
        $Vacation->date  = $request->date;
        $Vacation->end_date = $request->end_date;
        $Vacation->occasion = $request->occasion ? $request->occasion : null;
        $Vacation->created_by = GetEmployee(\Auth::user()->id)->employee_id;
        $Vacation->hour_number = $request->hour_number;
        $Vacation->time = $request->time;
        $Vacation->save();

        //Slack Notification
        $setting  = Utility::settings(\Auth::user()->creatorId());
        if (isset($setting['Vacation_notification']) && $setting['Vacation_notification'] == 1) {
            $msg = $request->occasion . ' ' . __("Vacation on") . ' ' . $request->date . '.';
            Utility::send_slack_msg($msg);
        }

        //Telegram Notification
        $setting  = Utility::settings(\Auth::user()->creatorId());
        if (isset($setting['telegram_Vacation_notification']) && $setting['telegram_Vacation_notification'] == 1) {
            $msg = $request->occasion . ' ' . __("Vacation on") . ' ' . $request->date . '.';
            Utility::send_telegram_msg($msg);
        }
        return response()->json(['success' => 'Request successfully created.'], 200);
    }


    //    public function update(Request $request, Vacation $Vacation)
    //    {
    //
    //        if(\Auth::user()->can('edit employees Vacations'))
    //        {
    //            $validator = \Validator::make(
    //                $request->all(), [
    //                    'date' => 'required|date|after_or_equal:today',
    //                    'date_to'  => 'nullable|date|after_or_equal:date',
    //                    'occasion' => 'required',
    //                ]
    //            );
    //
    //            if($validator->fails())
    //            {
    //                $messages = $validator->getMessageBag();
    //
    //                return $this->error($messages, 401);
    //            }
    //
    //            $Vacation->date     = $request->date;
    //            $Vacation->end_date       = $request->end_date;
    //            $Vacation->occasion = $request->occasion;
    //            $Vacation->save();
    //
    //            return $this->success([],'Vacation successfully updated.', 200);
    //        }
    //        else
    //        {
    //            return $this->error('error', __('Permission denied.'));
    //        }
    //
    //
    //    }

    public function destroy($id)
    {
        $vacation = employeePermissionsRequests::find($id);
        if ($vacation->created_by == GetEmployee(auth()->id())->employee_id) {
            $vacation->delete();
        } else {
            return response()->json(['errors' => __("You Can't Access Content .")], 200);
        }
        return response()->json(['success' => 'Request successfully deleted.'], 200);
    }

    public function getEmployeeRequests(Request $request, $page = 0, $limit = 10)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader || auth()->user()->type != 'employee') {


            $data = employeePermissionsRequests::with('creator.user')->select('id', 'date', 'end_date', 'occasion', 'created_by', 'approved_by', 'status')->where('date', '>=', '2023-05-01');


            if ($request->has('status')) {
                switch ($request->status) {
                    case 0:
                        $data = $data->where('approved_by', 0);
                        break;

                    case 1:
                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 1]);
                        break;

                    case 2:
                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 0]);
                        break;
                }
            }


            if ($request->has('employee_name')) {
                $name = $request->employee_name;

                $employees = Employee::where('report_to', GetEmployee(auth()->id())->id)->where('name', 'like', '%' . $name . '%')->orWhere('name_ar', 'like', '%' . $name . '%')->pluck('employee_id')->toArray();
                $data = $data->whereIn('created_by', $employees);
            } else {
                $emp = Employee::where('user_id', auth()->id())->first();
                $employees = Employee::where('report_to', $emp->id)->pluck('employee_id')->toArray();
                $data = $data->whereIn('created_by', $employees);
            }

            // if ($page >= 0 && $limit > 0) {
            //     $data = $data
            //         // ->skip($limit * $page)
            //         //     ->take($limit)
            //         ->paginate($limit);
            // } else {
            //     $data = $data->paginate($limit);
            //     // $data = $data->paginate(15);
            // }
            $count = $data->count();
            $data = $data->skip($page * $limit)->take($limit)->get()->map(function ($items) {
                if ($items['approved_by'] > 0) {
                    $items['status'] = ($items['status'] == 0) ? __('Declined') : __('Approved');
                } else $items['status'] =  __('Pending');

                $items['creator']['avatar'] = Storage::url($items->creator->user->avatar) ?? Storage::url('avatar.png');
                unset($items->creator->user);
                return $items;
            });


            // return response()->json(['data' => $data], 200);
            return response()->json([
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
                ]
            ], 200);
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 401);
        }
    }


    public function getSingleEmployeeRequests(Request $request, $employee_id, $page = 0, $limit = 0)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader || auth()->user()->type != 'employee') {

            $data = employeePermissionsRequests::with('creator.user')->where('created_by', $employee_id)->select('id', 'date', 'end_date', 'occasion', 'created_by', 'approved_by', 'status')->where('date', '>=', '2023-05-01');

            if ($request->has('status')) {
                switch ($request->status) {
                    case 0:
                        $data = $data->where('approved_by', 0);
                        break;

                    case 1:
                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 1]);
                        break;

                    case 2:
                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 0]);
                        break;
                }
            }

            $count = $data->count();

            $data = $data->skip($limit * $page)->take($limit)->get()->map(function ($items) {
                if ($items['approved_by'] > 0) {
                    $items['status'] = ($items['status'] == 0) ? __('Declined') : __('Approved');
                } else $items['status'] =  __('Pending');

                $items['creator']['avatar'] = Storage::url($items->creator->user->avatar) ?? Storage::url('avatar.png');
                unset($items->creator->user);
                return $items;
            });



            // return response()->json(['data' => $data], 200);
            return response()->json([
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
                ]
            ], 200);
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 401);
        }
    }


    public function accept(Request $request)
    {

        $validator = \Validator::make(
            $request->all(),
            [
                'id' => 'required|numeric'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 401);
        }


        $data = employeePermissionsRequests::whereId($request->id)->get();
        if (count($data) == 0) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        $employee = Employee::where('employee_id', $data[0]->created_by)->first();

        if ($employee->report_to != GetEmployee(auth()->id())->id) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        // elseif (strtotime($data[0]->date) < time()) {
        //     return response()->json(['errors' => 'Requests Date Expired.'], 200);
        // }

        // if ($data[0]->approved_by > 0) {
        //     $approved_by = 0;
        //     $message = "Refused";
        // } else {
        //     $approved_by = \Auth::user()->id;
        //     $message = "Accepted";
        // }
        // $op =  employeePermissionsRequests::whereId($request->id)->update(['approved_by' => $approved_by]);

        // if ($data[0]->status == 1) {
        //     $status = 0;
        //     $message = "Refused";
        // } else {
        $status = 1;
        $message = "Accepted";
        // }
        $op =  employeePermissionsRequests::whereId($request->id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);


        return response()->json(['success' => 'Requests successfully ' . $message], 200);
    }

    public function reject(Request $request)
    {

        $validator = \Validator::make(
            $request->all(),
            [
                'id' => 'required|numeric'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 401);
        }

        $data = employeePermissionsRequests::whereId($request->id)->get();

        if (count($data) == 0) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        $employee = Employee::where('employee_id', $data[0]->created_by)->first();

        if ($employee->report_to != GetEmployee(auth()->id())->id) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        // if ($data[0]->approved_by > 0) {
        //     $approved_by = 0;
        //     $message = "Refused";
        // } else {
        //     $approved_by = \Auth::user()->id;
        //     $message = "Accepted";
        // }
        // $op =  employeePermissionsRequests::whereId($request->id)->update(['approved_by' => $approved_by]);


        $status = 0;
        $message = "Refused";

        $op =  employeePermissionsRequests::whereId($request->id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);


        return response()->json(['success' => 'Requests successfully ' . $message], 200);
    }
}
