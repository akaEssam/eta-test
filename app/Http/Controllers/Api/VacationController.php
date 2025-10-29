<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Models\Vacation;
use App\Models\Utility;
use App\Models\VacationTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VacationController extends Controller
{

    public function index(Request $request, $page = 0, $limit = 15)
    {

        $data = Vacation::with('TypeDetails')->where('created_by', '=', GetEmployee(\Auth::user()->id)->employee_id)->orderBy('id', 'desc')->select(['id', 'occasion', 'date', 'end_date', 'approved_by', 'status', 'type', 'attachment'])->where('date', '>=', '2023-05-01');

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

            if (!empty($items['attachment'])) {

                $items['attachment'] =  str_replace("//storage", "/storage", asset(Storage::url("uploads/avatar/" . $items['attachment'])));
            }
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
    }

    public function store(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'date' => 'required|date|after_or_equal:today',
                'date_to' => 'nullable|date|after_or_equal:date',
                'occasion' => 'nullable',
                'attachment' => 'nullable|file'
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 401);
        }

        # Check if user requested another vacation on the same day
        // $request = Vacation::where('created_by', GetEmployee(\Auth::user()->id)->employee_id)->where('status', '!=', 0)->count();
        // if ($request > 0) {
        //     return response()->json(['errors' => __('You have another request')], 200);
        // }

        $fileNameToStore = null;
        if ($request->hasFile('attachment') && $request->file('attachment')) {
            $extension = $request->file('attachment')->getClientOriginalExtension();
            $fileNameToStore = rand(0, 99) . time() . '.' . $extension;
            $dir   = storage_path('uploads/Vacations/');

            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $request->file('attachment')->storeAs('uploads/Vacations/', $fileNameToStore);
        }

        $Vacation = new Vacation();
        $Vacation->date  = $request->date;
        $Vacation->end_date = $request->end_date;
        $Vacation->occasion = $request->occasion ? $request->occasion : null;
        $Vacation->type = $request->type;
        $Vacation->attachment = $fileNameToStore;
        $Vacation->created_by = GetEmployee(\Auth::user()->id)->employee_id;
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
        return response()->json(['success' => 'Vacation successfully created.'], 200);
    }

    public function destroy($id)
    {
        try {
            $vacation = Vacation::find($id);

            if (strtotime($vacation->date) < time()) {
                return response()->json(['errors' => 'Vacation Date Expired.'], 200);
            }

            if ($vacation->created_by == GetEmployee(\Auth::user()->id)->employee_id) {
                Vacation::find($id)->delete();
            } else {
                return response()->json(['errors' => __("You Can't Access Content .")], 200);
            }
            return response()->json(['success' => 'Vacation successfully deleted.'], 200);
        } catch (Eception $exception) {
            return response()->json(['errors' => __("Error Occurs Try Again .")], 200);
        }
    }

    public function getEmployeeVacation(Request $request, $page = 0, $limit = 10)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader || auth()->user()->type != "employee") {
            $emp = Employee::where('user_id', auth()->id())->first();
            $employees = Employee::where('report_to', $emp->id)->pluck('employee_id')->toArray();

            $data = Vacation::with('vacationType', 'creator.user')->select('id', 'date', 'end_date', 'occasion', 'type', 'created_by', 'approved_by', 'status')->where('date', '>=', '2023-05-01');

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
                $employeesIds = Employee::where('name', 'like', '%' . $name . '%')->orWhere('name_ar', 'like', '%' . $name . '%')->pluck('employee_id')->toArray();
                $data = $data->whereIn('created_by', $employeesIds);
            } else {
                $data = $data->whereIn('created_by', $employees);
            }

            $count = $data->count();

            $data = $data->skip($page * $limit)
                ->take($limit)
                ->get()
                ->map(function ($items) {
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
            return response()->json(['errors' => 'Denied To Acces Content'], 401);
        }
    }

    public function getSingleEmployeeVacation(Request $request, $employee_id, $page = 0, $limit = 0)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader) {
            $data = Vacation::with('creator.user', 'vacationType')->where('created_by', $employee_id)->select('id', 'date', 'end_date', 'occasion', 'type', 'created_by', 'approved_by', 'status')->where('date', '>=', '2023-05-01');

            if ($request->has('status')) {
                switch ($request->status) {
                    case 0:

                        $data = $data->where('approved_by', 0);
                        $count = $data->count();
                        $data = $data->skip($page * $limit)->take($limit)->get();
                        break;

                    case 1:

                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 1]);
                        $count = $data->count();
                        $data = $data->skip($page * $limit)->take($limit)->get();
                        break;

                    case 2:

                        $data = $data->where(['approved_by' =>  auth()->user()->id, 'status' => 0]);
                        $count = $data->count();
                        $data = $data->skip($page * $limit)->take($limit)->get();
                        break;
                }
            } else {
                $count = $data->count();
                $data = $data->skip($page * $limit)->take($limit)->get();
            }

            $data = $data->map(function ($items) {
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

        $data = Vacation::whereId($request->id)->get();

        if (count($data) == 0) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        $employee = Employee::where('employee_id', $data[0]->created_by)->first();

        if ($employee->report_to != GetEmployee(auth()->id())->id) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }
        // elseif (strtotime($data[0]->date) < time()) {
        //     return response()->json(['errors' => 'Vacation Date Expired.'], 200);
        // }

        // if ($data[0]->approved_by > 0) {
        //     $approved_by = 0;
        //     $message = "Refused";
        // } else {
        //     $approved_by = \Auth::user()->id;
        //     $message = "Accepted";
        // }
        // $op =  Vacation::whereId($request->id)->update(['approved_by' => $approved_by]);


        if ($data[0]->status == 1) {
            $status = 0;
            $message = "Refused";
        } else {
            $status = 1;
            $message = "Accepted";
        }
        $op =  Vacation::whereId($request->id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);

        return response()->json(['success' => 'Vacation successfully ' . $message], 200);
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

        $data = Vacation::whereId($request->id)->get();



        if ((count($data)) == 0) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        $employee = Employee::where('employee_id', $data[0]->created_by)->first();


        if ($employee->report_to != GetEmployee(auth()->id())->id) {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }

        $status = 0;
        $message = "Refused";

        $op =  Vacation::whereId($request->id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);

        return response()->json(['success' => 'Vacation successfully ' . $message], 200);
    }


    public function getVacationTypes($page = 0, $limit = 15)
    {
        $employee_id = GetEmployee(\Auth::user()->id)->employee_id;
        $employee_join_date = GetEmployee(\Auth::user()->id)->company_doj;
        $employee_job_type = GetEmployee(\Auth::user()->id)->is_full;
        $count = VacationTypes::count();

        $data = VacationTypes::skip($page * $limit)->take($limit)->get()->map(function ($items) use ($employee_id, $employee_join_date, $employee_job_type) {
            $items['icon'] = url('storage/uploads/VacationsTypes/' . $items['icon']);
            $items['has_paper'] = $items['has_paper'] ? true : false;
            $items['available_to_use'] = $items['is_available'] ? true : false;
            $items['is_part'] = $items['is_part'] ? true : false;
            $items['gender'] = $items['gender'];

            $items['available'] = true;
            // Check if employee with period  more than 3 month
            $joinData = getMonthsDiffFromGivenDate($employee_join_date);
            if ($joinData < 3 && !in_array($items['id'], [5, 6]))  $items['available'] = false;
            // to handle part time job .
            if ($employee_job_type == 0 && !$items['id'] != 6)  $items['available'] = false;

            $removed = ['created_at', 'updated_at', 'created_by'];

            foreach ($removed as $key => $value) {
                unset($items[$value]);
            }

            $items['employee_statistics'] = getEmployeeVacationsStatistics($employee_id, $items['id'], $employee_join_date);

            if ($items['id'] == 1 && $items['employee_statistics']['reset'] > 0) {
                session()->put('annual_vacation', true);
            }


            if ($items['id'] == 6 && session()->has('annual_vacation')) {
                $items['available_to_use'] = false;
            }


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
            ],
        ], 200);
    }


    public function checkEmployeeVacationInMonth(Request $request)
    {
        $employee_id = GetEmployee(\Auth::user()->id)->employee_id;
        $count = CheckEmployeeVacationCount($request->type, $employee_id);

        return response()->json(['data' => $count], 200);
    }
}
