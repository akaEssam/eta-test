<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\employeePermissionsRequests;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmployeepermissionsRequestsController extends Controller
{
    public function index(Request $request)
    {

        if (\Auth::user()->can('manage Employee Requests') || true) {
            if (\Auth::user()->type == 'Team Leader') {

                $dep_id = getManagerDepartment(\Auth::user()->id);
                $employees = Employee::whereIn('department_id', $dep_id)->pluck('user_id')->toArray();

                $requests = employeePermissionsRequests::whereIn('created_by', $employees);
            } elseif (\Auth::user()->type == 'Hr manager') {
                $requests = new employeePermissionsRequests;
            } elseif (\Auth::user()->type == 'accountant') {

                $users_id = User::where('type', '!=', 'hr')
                    ->pluck('id')
                    ->toArray();
                $employees = Employee::whereIn('user_id', $users_id)->pluck('employee_id')->toArray();
                $requests = employeePermissionsRequests::whereIn('created_by', $employees);
            } elseif (\Auth::user()->type == 'hr') {

                $users_id = User::where('type', '!=', 'accountant')
                    ->pluck('id')
                    ->toArray();
                $employees = Employee::whereIn('user_id', $users_id)->pluck('employee_id')->toArray();
                $requests = employeePermissionsRequests::whereIn('created_by', $employees);
            } else {

                if (applyBranch()) {
                    $employees = Employee::where('branch_id', applyBranch())->pluck('user_id')->toArray();
                    $requests = employeePermissionsRequests::whereIn('created_by', $employees);
                } else {
                    $requests = employeePermissionsRequests::orderBy('id', 'desc'); //where('created_by', '=', \Auth::user()->id);
                }
            }

            if (!empty($request->start_date)) {
                $requests->where('date', '>=', $request->start_date);
            }
            if (!empty($request->end_date)) {
                $requests->where('date', '<=', $request->end_date);
            }
            $requests = $requests->get();

            return view('employeePermissionsRequests.index', compact('requests'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create Employee Requests')) {
            return view('employeePermissionsRequests.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create Employee Requests')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required|date|after_or_equal:today',
                    'date_to' => 'nullable|date|after_or_equal:date',
                    'occasion' => 'required',
                    'hour_number' => 'required',
                    'time' => 'required'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            // if (!CheckEmployeeRequestsLimit(auth()->user()->id)) {
            //     return redirect()->back()->with('error', 'You have exceeded the number of requests allowed');
            // }


            if (!CheckEmployeeRequestLimit(GetEmployee(\Auth::user()->id)->employee_id, $request->hour_number)) {
                return redirect()->back()->with('error', 'You have exceeded the number of requests allowed');
            }


            $Vacation = new employeePermissionsRequests();
            $Vacation->date = $request->date;
            $Vacation->end_date = $request->end_date;
            $Vacation->occasion = $request->occasion;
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

            return redirect()->route('requests.Employee-Permissions-Requests.index')->with(
                'success',
                'permission Request successfully created.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function edit($id)
    {
        if (\Auth::user()->can('edit Employee Requests')) {
            $request = employeePermissionsRequests::find($id);
            return view('employeePermissionsRequests.edit', compact('request'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {

        if (\Auth::user()->can('edit Employee Requests')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required|date|after_or_equal:today',
                    'date_to'  => 'nullable|date|after_or_equal:date',
                    'occasion' => 'required',
                    'hour_number' => 'required',
                    'time' => 'required'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            employeePermissionsRequests::whereId($id)->update(['date' => $request->date, 'end_date' => $request->end_date, 'occasion' => $request->occasion, 'hour_number' => $request->hour_number, 'time' => $request->time]);

            return redirect()->route('requests.Employee-Permissions-Requests.index')->with(
                'success',
                'Employee Request successfully updated.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete Employee Requests')) {
            employeePermissionsRequests::whereId($id)->delete();
            return redirect()->route('requests.Employee-Permissions-Requests.index')->with(
                'success',
                'Vacation successfully deleted.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function calender(Request $request)
    {
        if (\Auth::user()->can('manage Employee Requests')) {
            $transdate = date('Y-m-d', time());

            $dep_id = getManagerDepartment(\Auth::user()->id);
            $Vacations = employeePermissionsRequests::join('employees', 'employee_permissions_requests.created_by', '=', 'employees.user_id')->where(['employees.department_id' =>  $dep_id]);

            if (!empty($request->start_date)) {
                $Vacations->where('date', '>=', $request->start_date);
            }
            if (!empty($request->end_date)) {
                $Vacations->where('date', '<=', $request->end_date);
            }
            $Vacations = $Vacations->get();

            $arrVacations = [];

            foreach ($Vacations as $Vacation) {

                $arr['id']        = $Vacation['id'];
                $arr['title']     = $Vacation['occasion'];
                $arr['start']     = $Vacation['date'];
                $arr['end']       = $Vacation['end_date'];
                $arr['className'] = 'event-primary';
                $arr['url']       = route('requests.Employee-Permissions-Requests.edit', $Vacation['id']);
                $arrVacations[]    = $arr;
            }
            $arrVacations = str_replace('"[', '[', str_replace(']"', ']', json_encode($arrVacations)));


            return view('employeePermissionsRequests.calender', compact('arrVacations', 'transdate', 'Vacations'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function accept($id)
    {

        if (\Auth::user()->can('accept Employee Requests')) {
            $dep_id = getManagerDepartment(\Auth::user()->id);
            $Vacations = employeePermissionsRequests::join('employees', 'employee_permissions_requests.created_by', '=', 'employees.user_id')->where(['employee_permissions_requests.id' => $id, 'employees.department_id' =>  $dep_id])->count();

            $data = employeePermissionsRequests::whereId($id)->get();

            if ((count($data) && $Vacations) == 0) {
                return redirect()->back()->with('error', __("Can't Access Content"));
            } elseif (strtotime($data[0]->date) <= time()) {
                return redirect()->back()->with('error', __("Vacation Date Expired."));
            }

            try {

                if ($data[0]->status == 1) {
                    $status = 0;
                    $message = "Refused";
                } else {
                    $status = 1;
                    $message = "Accepted";
                }
                $op =  employeePermissionsRequests::whereId($id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);

                return redirect()->route('requests.Employee-Permissions-Requests.index')->with(
                    'success',
                    'employee Request successfully ' . $message . '.'
                );
            } catch (\Exception $exception) {
                dd($exception->getMessage());

                // Used to add data in Log File .
                Log::error($exception->getMessage() . '||' . $exception->getLine());

                return redirect()->route('requests.Employee-Permissions-Requests.index')->with(
                    'error',
                    'Some Error Occurs Please Try Again.'
                );
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
