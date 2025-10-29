<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Vacation;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VacationController extends Controller
{

    public function index(Request $request)
    {

        if (\Auth::user()->can('manage employees Vacations')) {
            if (\Auth::user()->type == 'Team Leader') {

                $dep_id = getManagerDepartment(\Auth::user()->id);
                $employees = Employee::whereIn('department_id', $dep_id)->pluck('employee_id')->toArray();

                $Vacations = Vacation::whereIn('created_by', $employees);
            } elseif (\Auth::user()->type == 'Hr manager') {
                $Vacations = new Vacation;
            } elseif (\Auth::user()->type == 'accountant') {

                $users_id = User::where('type', '!=', 'hr')
                    ->pluck('id')
                    ->toArray();
                $employees = Employee::whereIn('user_id', $users_id)->pluck('employee_id')->toArray();


                $Vacations =  Vacation::whereIn('created_by', $employees);
            } elseif (\Auth::user()->type == 'hr') {

                    $users_id = User::where('type', '!=', 'accountant')
                    ->pluck('id')
                    ->toArray();
                $employees = Employee::whereIn('user_id', $users_id)->pluck('employee_id')->toArray();
                $Vacations =  Vacation::whereIn('created_by', $employees);
            } else {
                if (applyBranch()) {
                    $employees = Employee::where('branch_id', applyBranch())->pluck('user_id')->toArray();
                    $Vacations = Vacation::whereIn('created_by', $employees);
                } else {
                    $Vacations = new Vacation;
                }
            }

            if (!empty($request->start_date)) {
                $Vacations->where('date', '>=', $request->start_date);
            }
            if (!empty($request->end_date)) {
                $Vacations->where('date', '<=', $request->end_date);
            }
            $Vacations = $Vacations->orderBy('date', 'desc')->get()->map(function ($vacation) {
                $employee = Employee::where('user_id', $vacation->created_by)->get();
                if (count($employee) > 0) {
                    $reportedTo = Employee::where('user_id', $employee[0]->report_to)->get();
                    if (count($reportedTo) > 0) {
                        $vacation->acceptVacation = true;
                    } else {
                        $vacation->acceptVacation = false;
                    }
                } else {
                    $vacation->acceptVacation = false;
                }

                return $vacation;
            });

            return view('vacation.index', compact('Vacations'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create employees Vacations')) {
            return view('vacation.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create employees Vacations')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required|date|after_or_equal:today',
                    'date_to' => 'nullable|date|after_or_equal:date',
                    'occasion' => 'required',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $Vacation             = new Vacation();
            $Vacation->date       = $request->date;
            $Vacation->end_date   = $request->end_date;
            $Vacation->occasion   = $request->occasion;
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

            return redirect()->route('vacation.index')->with(
                'success',
                'Vacation successfully created.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function show(Vacation $Vacation)
    {
        //
    }


    public function edit(Vacation $Vacation)
    {
        if (\Auth::user()->can('edit employees Vacations')) {
            return view('vacation.edit', compact('Vacation'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, Vacation $Vacation)
    {

        if (\Auth::user()->can('edit employees Vacations')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required|date|after_or_equal:today',
                    'date_to'  => 'nullable|date|after_or_equal:date',
                    'occasion' => 'required',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $Vacation->date = $request->date;
            $Vacation->end_date = $request->end_date;
            $Vacation->occasion = $request->occasion;
            $Vacation->save();

            return redirect()->route('vacation.index')->with(
                'success',
                'Vacation successfully updated.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy(Vacation $Vacation)
    {
        if (\Auth::user()->can('delete employees Vacations')) {
            $Vacation->delete();

            return redirect()->route('vacation.index')->with(
                'success',
                'Vacation successfully deleted.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function calender(Request $request)
    {
        if (\Auth::user()->can('manage employees Vacations')) {
            $transdate = date('Y-m-d', time());

            $dep_id = getManagerDepartment(\Auth::user()->id);
            $Vacations = Vacation::join('employees', 'vacations.created_by', '=', 'employees.user_id')->where(['employees.department_id' =>  $dep_id]);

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
                $arr['url']       = route('vacation.edit', $Vacation['id']);
                $arrVacations[]    = $arr;
            }
            $arrVacations = str_replace('"[', '[', str_replace(']"', ']', json_encode($arrVacations)));


            return view('Vacation.calender', compact('arrVacations', 'transdate', 'Vacations'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function accept($id)
    {

        if (\Auth::user()->can('accept employees Vacations')) {
            $vacation = Vacation::find($id);

            // $dep_id = getManagerDepartment(\Auth::user()->id);
            // $Vacations = Vacation::join('employees', 'vacations.created_by', '=', 'employees.user_id')->where(['vacations.id' => $id, 'employees.department_id' =>  $dep_id])->count();
            $employee = Employee::where('user_id', $vacation->created_by)->get();
            if (count($employee) > 0) {
                $reportedTo = Employee::where('user_id', $employee[0]->report_to)->get();
            } else {
                $reportedTo = [];
            }



            $data = Vacation::whereId($id)->get();
            // if ((count($data) && $Vacations) == 0) {
            if ((count($data) && count($employee) && count($reportedTo)) == 0) {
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
                $op =  Vacation::whereId($id)->update(['approved_by' => \Auth::user()->id, 'status' => $status]);

                return redirect()->route('vacation.index')->with(
                    'success',
                    'Vacation successfully ' . $message . '.'
                );
            } catch (\Exception $exception) {
                // Used to add data in Log File .
                Log::error($exception->getMessage() . '||' . $exception->getLine());

                return redirect()->route('vacation.index')->with(
                    'error',
                    'Some Error Occurs Please Try Again.'
                );
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
