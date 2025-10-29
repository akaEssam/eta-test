<?php

namespace App\Http\Controllers;

use App\Imports\EmployeesImport;
use App\Models\AttendanceEmployee;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Document;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\employeePermissionsRequests;
use App\Models\ExperienceCertificate;
use App\Models\JoiningLetter;
use App\Models\Loan;
use App\Models\Meeting;
use App\Models\NOC;
use App\Models\Plan;
use App\Models\Termination;
use App\Models\User;
use App\Models\Utility;
use App\Models\Vacation;
use Exception;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

//use Faker\Provider\File;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (\Auth::user()->can('manage employee')) {
            $toHideIds = Employee::whereIn('employee_id', [102, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

            if (Auth::user()->type == 'employee') {
                $employees = Employee::where('user_id', '=', Auth::user()->id)->whereNotIn('user_id', $toHideIds)->get();
            }
            if (in_array(Auth::user()->type, ['Main', 'Hr manager'])) {
                $usersId = User::whereIn('type', ['super admin', 'Main', 'company'])->pluck('id')->toArray();
                $usersId[] =  Auth::user()->id;
                $employees = Employee::whereNotIn('user_id', $usersId)->whereNotIn('user_id', $toHideIds)->get();
            } elseif (Auth::user()->type == 'Team Leader') {
                if (count(getManagerDepartment(Auth::user()->id))) {
                    $employees = Employee::where([['department_id', getManagerDepartment(Auth::user()->id)[0]], ['user_id', '!=', Auth::user()->id]])->whereNotIn('user_id', $toHideIds)->get();
                } else {
                    return redirect()->back()->with('error', __('Permission denied.'));
                }
            } else {
                if (applyBranch()) {
                    $employees = Employee::where('branch_id', applyBranch())->get();
                } else {
                    // $employees = Employee::where('created_by', \Auth::user()->creatorId())->get();
                    $employees = Employee::get();
                }
            }

            return view('employee.index', compact('employees'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create employee')) {
            $toHideIds = Employee::whereIn('employee_id', [102, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

            $company_settings = Utility::settings();
            $documents        = Document::where('created_by', \Auth::user()->creatorId())->get();
            // $branches         = Branch::pluck('name', 'id');
            $branches         = Branch::get()->pluck('name', 'id');
            $departments      = Department::pluck('name', 'id');
            $designations     = Designation::pluck('name', 'id');
            $employees        = Employee::where('created_by', \Auth::user()->creatorId())->whereNotIn('user_id', $toHideIds)->get();
            $employeesId      = \Auth::user()->employeeIdFormat($this->employeeNumber());
            $roles = Role::all();
            return view('employee.create', compact('employees', 'employeesId', 'departments', 'designations', 'documents', 'branches', 'company_settings', 'roles'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {

        if (\Auth::user()->can('create employee')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'dob' => 'required',
                    'gender' => 'required',
                    'phone' => 'required',
                    'address' => 'required',
                    'email' => 'required|unique:users',
                    // 'password' => 'required',
                    'department_id' => 'required',
                    'designation_id' => '',
                    'document.*' => 'mimes:jpeg,png,jpg,gif,svg,pdf,doc,zip|max:20480',
                    'salary' => 'nullable',
                    'report_to' => 'nullable',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->withInput()->with('error', $messages->first());
            }

            if ($request->type) {
                $type = ($request->type);
            } else {
                $type = 'Employee';
            }

            DB::beginTransaction();

            try {

                $user = User::create(
                    [
                        'name' => $request['name'],
                        'email' => $request['email'],
                        // 'gender'=>$request['gender'],
                        'password' => Hash::make("0000"),
                        'type' => 'employee',
                        'lang' => 'en',
                        'created_by' => \Auth::user()->creatorId(),
                        'type' => $type

                    ]
                );
                $user->save();


                $user->assignRole($type);



                if (!empty($request->document) && !is_null($request->document)) {
                    $document_implode = implode(',', array_keys($request->document));
                } else {
                    $document_implode = null;
                }

                $has_commission = 0;
                $commission_value = null;
                if ($request->has('has_commission')) {
                    $has_commission = 1;
                    $commission_value = $request->commission_value;
                }


                $employee = Employee::create(
                    [
                        'user_id' => $user->id,
                        'name' => $request['name'],
                        'dob' => $request['dob'],
                        'gender' => $request['gender'],
                        'phone' => $request['phone'],
                        'address' => $request['address'],
                        'email' => $request['email'],
                        'password' => Hash::make("0000"),
                        'employee_id' => $this->employeeNumber(),
                        'branch_id' => $request['branch_id'],
                        'department_id' => $request['department_id'],
                        // 'designation_id' => $request['designation_id'],
                        'salary' => $request['salary'],
                        'company_doj' => $request['company_doj'],
                        'documents' => $document_implode,
                        'account_holder_name' => $request['account_holder_name'],
                        'account_number' => $request['account_number'],
                        'bank_name' => $request['bank_name'],
                        'bank_identifier_code' => $request['bank_identifier_code'],
                        'branch_location' => $request['branch_location'],
                        'tax_payer_id' => $request['tax_payer_id'],
                        'created_by' => \Auth::user()->creatorId(),
                        'has_commission' => $has_commission,
                        'commission_value' => $commission_value,
                        'is_full' => $request['is_full'],
                        'parttimetype' => ($request['is_full'] == 1 ? 0 : $request['parttimetype']),
                        'parttimevalue' => ($request['is_full'] == 1 ? 0 : $request['parttimevalue']),
                        'is_top_management' => $request['is_top_management'] ? 1 : 0,
                        'report_to' => $request['report_to'],
                        'name_ar' => $request['name_ar'],
                        'position' => $request['position'],
                        'identity' => $request['identity'],
                        'religion' => $request['religion'],
                    ]
                );

                // $reportToBecomeTeamLeader = User::where('id', $request['report_to'])->update(['type' => 'Team Leader']);
                $reportToBecomeTeamLeader = Employee::where('id', $request['report_to'])->update(['is_teamleader' => 1]);


                # Documents
                if ($request->hasFile('document')) {
                    foreach ($request->document as $key => $document) {

                        $filenameWithExt = $request->file('document')[$key]->getClientOriginalName();
                        $filename        = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension       = $request->file('document')[$key]->getClientOriginalExtension();
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                        $dir             = storage_path('uploads/document/');
                        $image_path      = $dir . $filenameWithExt;

                        if (File::exists($image_path)) {
                            File::delete($image_path);
                        }

                        if (!file_exists($dir)) {
                            mkdir($dir, 0777, true);
                        }
                        $path              = $request->file('document')[$key]->storeAs('uploads/document/', $fileNameToStore);
                        $employee_document = EmployeeDocument::create(
                            [
                                'employee_id' => $employee['employee_id'],
                                'document_id' => $key,
                                'document_value' => $fileNameToStore,
                                'created_by' => \Auth::user()->creatorId(),
                            ]
                        );
                        $employee_document->save();
                    }
                }

                // start to insert employee shifts ...
                if ($request->has('days_all')) {
                    Employee::where('id',  $employee['employee_id'])->update(['work_type' => 1, 'from' => $request->from_all, 'to' => $request->to_all]);
                    DB::table('employee_shifts_times')->where('employee_id',  $employee['employee_id'])->delete();
                } else {
                    if ($request->has('days')) {
                        DB::table('employee_shifts_times')->where('employee_id',  $employee['employee_id'])->delete();
                        $data =  $this->prepareShiftsData($request->days, $request->from, $request->to, $employee);
                        DB::table('employee_shifts_times')->insert($data);
                        Employee::where('id',  $employee['employee_id'])->update(['work_type' => 2, 'from' => null, 'to' => null]);
                    }
                }
                DB::commit();
                return redirect()->route('employee.index')->with('success', __('Employee  successfully created.'));
            } catch (Exception $e) {
                dd($e);
                DB::rollback();
                Log::write($e->getMessage());
                return redirect()->back()->with('error', __('try again.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);

        if (\Auth::user()->can('edit employee')) {
            $toHideIds = Employee::whereIn('employee_id', [102, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

            $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
            // $branches     = Branch::pluck('name', 'id');
            $branches         = Branch::get()->pluck('name', 'id');
            $branches->prepend(__('Select Branch'), '');
            $departments  = Department::pluck('name', 'id');
            $designations = Designation::pluck('name', 'id');
            $employee     = Employee::find($id);
            $employeesId  = \Auth::user()->employeeIdFormat(!empty($employee->employee_id) ? $employee->employee_id : '');
            $departmentData  = Department::where('created_by', \Auth::user()->creatorId())->where('branch_id', $employee->branch_id)->get()->pluck('name', 'id');
            $leaders = Employee::join('users', 'employees.user_id', '=', 'users.id')->where('users.type', 'like', '%Team Leader%')->pluck('employees.name', 'employees.user_id')->toArray();
            $employees        = Employee::where('created_by', \Auth::user()->creatorId())->whereNotIn('user_id', $toHideIds)->get();
            $type = User::where('id', $employee->user_id)->pluck('type')->toArray();
            $shifts = DB::table('employee_shifts_times')->where('employee_id', $id)->get();
            $shifts = $this->prepareemployeeShiftsDataforView($shifts);

            $roles = Role::all();
            return view('employee.edit', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents', 'departmentData', 'leaders', 'type', 'shifts', 'employees', 'roles'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, $id)
    {

        if (\Auth::user()->can('edit employee')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'dob' => 'required',
                    'gender' => 'required',
                    'phone' => 'required|numeric',
                    'address' => 'required',
                    'document.*' => 'mimes:jpeg,png,jpg,gif,svg,pdf,doc,zip|max:20480',
                    'password' => 'nullable'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $employee = Employee::findOrFail($id);

            if ($request->document) {
                foreach ($request->document as $key => $document) {
                    if (!empty($document)) {
                        $filenameWithExt = $request->file('document')[$key]->getClientOriginalName();
                        $filename        = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension       = $request->file('document')[$key]->getClientOriginalExtension();
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;

                        $dir             = 'uploads/document/';
                        $image_path = $dir . $filenameWithExt;

                        if (File::exists($image_path)) {
                            File::delete($image_path);
                        }
                        $path = \Utility::upload_coustom_file($request, 'document', $fileNameToStore, $dir, $key, []);

                        if ($path['flag'] == 1) {
                            $url = $path['url'];
                        } else {
                            return redirect()->back()->with('error', __($path['msg']));
                        }

                        $employee_document = EmployeeDocument::where('employee_id', $employee->employee_id)->where('document_id', $key)->first();

                        if (!empty($employee_document)) {
                            $employee_document->document_value = $fileNameToStore;
                            $employee_document->save();
                        } else {
                            $employee_document                 = new EmployeeDocument();
                            $employee_document->employee_id    = $employee->employee_id;
                            $employee_document->document_id    = $key;
                            $employee_document->document_value = $fileNameToStore;
                            $employee_document->save();
                        }
                    }
                }
            }

            $employee = Employee::findOrFail($id);
            $input    = $request->all();

            $has_commission = 0;
            $commission_value = null;

            if ($request->has('has_commission')) {
                $has_commission = 1;
                $commission_value = $request->commission_value;
            }

            if ($request->has('password')) {
                $input['password'] = Hash::make($request->password);
            }

            $input['has_commission'] = $has_commission;
            $input['commission_value'] = $commission_value;

            if (isset($request['is_full']) && $request['is_full'] == 1) {
                $input['is_full'] = $request['is_full'];
            } else {
                $input['is_full'] = $request['is_full'];
            }

            if (isset($request['is_full']) && $request['is_full'] == 0) {
                $input['parttimetype'] = $request['parttimetype'];
                $input['parttimevalue'] = $request['parttimevalue'];
            } else {
                $input['parttimetype'] = $employee->parttimetype;
                $input['parttimevalue'] = $employee->parttimevalue;
            }

            if (isset($request['is_top_management'])) {
                $input['is_top_management'] = $request['is_top_management'];
            } else {
                $input['is_top_management'] = 0;
            }

            if (isset($request['report_to'])) {
                $input['report_to'] = $request['report_to'];
                $reportToBecomeTeamLeader = Employee::where('id', $request['report_to'])->update(['is_teamleader' => 1]);
            } else {
                $input['report_to'] = $employee->report_to;
            }



            $employee->fill($input)->save();
            $employee = Employee::find($id);
            $user = User::where('id', $employee->user_id)->first();
            if (!empty($user)) {
                $user->name = $employee->name;
                $user->email = $employee->email;
                if ($request->has('password')) {
                    $user->password = Hash::make($request->password);
                }
                $user->save();
            }



            // start to insert employee shifts ...
            if ($request->has('days_all')) {
                Employee::where('id', $id)->update(['work_type' => 1, 'from' => $request->from_all, 'to' => $request->to_all]);
                DB::table('employee_shifts_times')->where('employee_id', $id)->delete();
            } else {
                if ($request->has('days')) {
                    DB::table('employee_shifts_times')->where('employee_id', $id)->delete();
                    $data =  $this->prepareShiftsData($request->days, $request->from, $request->to, $employee);
                    DB::table('employee_shifts_times')->insert($data);
                    Employee::where('id', $id)->update(['work_type' => 2, 'from' => null, 'to' => null]);
                }
            }





            if ($request->salary) {
                return redirect()->route('setsalary.index')->with('success', 'Employee successfully updated.');
            }

            if (\Auth::user()->type != 'employee') {
                return redirect()->route('employee.index')->with('success', 'Employee successfully updated.');
            } else {
                return redirect()->route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))->with('success', 'Employee successfully updated.');
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {

        if (Auth::user()->can('delete employee')) {
            $employee      = Employee::findOrFail($id);
            $user          = User::where('id', $employee->user_id)->first();
            $emp_documents = EmployeeDocument::where('employee_id', $employee->employee_id)->get();
            // $employee->delete();
            // $user->delete();
            $deleteEmployee = Employee::where('id', $id)->delete();
            $deleteUser = User::where('id', $user->id)->delete();
            $dir = storage_path('uploads/document/');
            foreach ($emp_documents as $emp_document) {
                $emp_document->delete();
                if (!empty($emp_document->document_value)) {
                    unlink($dir . $emp_document->document_value);
                }
            }

            return redirect()->route('employee.index')->with('success', 'Employee successfully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show($id)
    {
        if (\Auth::user()->can('view employee')) {
            $empId        = Crypt::decrypt($id);
            $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
            $branches     = Branch::pluck('name', 'id');
            $branches->prepend(__('Select Branch'), '');
            $departments  = Department::pluck('name', 'id');
            $designations = Designation::pluck('name', 'id');

            $employee     = Employee::where('id', $empId)->first();


            $employeesId  = \Auth::user()->employeeIdFormat(!empty($employee->employee_id) ? $employee->employee_id : '');


            # Meetings
            $meetings = Meeting::where('created_by', Crypt::decrypt($id))->orderBy('id', 'desc');

            if (request()->has('meetings_from') && request()->get('meetings_from') != null) {
                $meetingsFrom = request()->get('meetings_from') . ' 00:00:00';

                if (request()->has('meetings_from') && request()->get('meetings_from') != null) {
                    $meetingsTo = request()->get('meetings_to') . ' 23:59:59';
                } else {
                    $meetingsTo = date('Y-m-d') . ' 23:59:59';
                }

                $meetings = $meetings->whereBetween('created_at', [$meetingsFrom, $meetingsTo]);
            }
            $meetings = $meetings->get();

            # Vacations
            $vacations = Vacation::where('created_by', $employee->employee_id)->orderBy('id', 'desc');


            if (request()->has('vacations_from') && request()->get('vacations_from') != null) {
                $vacationsFrom = request()->get('vacations_from') . ' 00:00:00';

                if (request()->has('vacations_to') && request()->get('vacations_to') != null) {
                    $vacationsTo = request()->get('vacations_to') . ' 23:59:59';
                } else {
                    $vacationsTo = date('Y-m-d') . ' 23:59:59';
                }

                $vacations = $vacations->whereBetween('created_at', [$vacationsFrom, $vacationsTo]);
            }
            $vacations = $vacations->get();



            # Attendance
            $attendance = AttendanceEmployee::where('employee_id', Crypt::decrypt($id))->orderBy('id', 'desc');

            if (request()->has('attendance_from') && request()->get('attendance_from') != null) {
                $attendeceFrom = request()->get('attendance_from') . ' 00:00:00';

                if (request()->has('attendence_to') && request()->get('attendence_to') != null) {
                    $attendeceTo = request()->get('attendence_to') . ' 23:59:59';
                } else {
                    $attendeceTo = date('Y-m-d') . ' 23:59:59';
                }

                $vacations = $vacations->whereBetween('created_at', [$attendeceFrom, $attendeceTo]);
            }

            $attendance = $attendance->get();



            # Requests
            $requests = employeePermissionsRequests::where('created_by', $employee->employee_id)->orderBy('id', 'desc');

            if (request()->has('request_dateFrom') && request()->get('request_dateFrom') != null) {
                $attendeceFrom = request()->get('request_dateFrom') . ' 00:00:00';

                if (request()->has('request_dateTo') && request()->get('request_dateTo') != null) {
                    $attendeceTo = request()->get('request_dateTo') . ' 23:59:59';
                } else {
                    $attendeceTo = date('Y-m-d') . ' 23:59:59';
                }

                $requests = $requests->whereBetween('created_at', [$attendeceFrom, $attendeceTo]);
            }

            $requests = $requests->get();

            # SalaryOnDemand
            $loans = Loan::where('employee_id', $employee->user_id)->orderBy('id', 'desc');

            if (request()->has('loan_dateFrom') && request()->get('loan_dateFrom') != null) {
                $attendeceFrom = request()->get('loan_dateFrom') . ' 00:00:00';

                if (request()->has('loan_dateTo') && request()->get('loan_dateTo') != null) {
                    $attendeceTo = request()->get('loan_dateTo') . ' 23:59:59';
                } else {
                    $attendeceTo = date('Y-m-d') . ' 23:59:59';
                }

                $loans = $loans->whereBetween('created_at', [$attendeceFrom, $attendeceTo]);
            }

            $loans = $loans->get();


            return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents', 'meetings', 'vacations', 'attendance', 'requests', 'loans'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function json(Request $request)
    {
        $designations = Designation::where('department_id', $request->department_id)->get()->pluck('name', 'id')->toArray();

        return response()->json($designations);
    }

    function employeeNumber()
    {
        $latest = Employee::where('created_by', '=', \Auth::user()->creatorId())->latest()->first();
        if (!$latest) {
            return 1;
        }

        return $latest->employee_id + 1;
    }

    public function profile(Request $request)
    {
        if (\Auth::user()->can('manage employee profile')) {
            $employees = Employee::where('created_by', \Auth::user()->creatorId());
            if (!empty($request->branch)) {
                $employees->where('branch_id', $request->branch);
            }
            if (!empty($request->department)) {
                $employees->where('department_id', $request->department);
            }
            if (!empty($request->designation)) {
                $employees->where('designation_id', $request->designation);
            }
            $employees = $employees->get();

            $brances = Branch::pluck('name', 'id');
            $brances->prepend('All', '');

            $departments = Department::pluck('name', 'id');
            $departments->prepend('All', '');

            $designations = Designation::pluck('name', 'id');
            $designations->prepend('All', '');

            return view('employee.profile', compact('employees', 'departments', 'designations', 'brances'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function profileShow($id)
    {
        if (\Auth::user()->can('show employee profile')) {
            $empId        = Crypt::decrypt($id);
            $documents    = Document::where('created_by', \Auth::user()->creatorId())->get();
            $branches     = Branch::pluck('name', 'id');
            $departments  = Department::pluck('name', 'id');
            $designations = Designation::pluck('name', 'id');
            $employee     = Employee::find($empId);
            $employeesId  = \Auth::user()->employeeIdFormat($employee->employee_id);

            return view('employee.show', compact('employee', 'employeesId', 'branches', 'departments', 'designations', 'documents'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function lastLogin()
    {
        $users = User::where('created_by', \Auth::user()->creatorId())->get();

        return view('employee.lastLogin', compact('users'));
    }

    public function employeeJson(Request $request)
    {
        $employees = Employee::where('branch_id', $request->branch)->get()->pluck('name', 'id')->toArray();

        return response()->json($employees);
    }

    public function getdepartment(Request $request)
    {

        if ($request->branch_id == 0) {
            $departments = Department::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id')->toArray();
        } else {
            // $departments = Department::where('created_by', '=', \Auth::user()->creatorId())->where('branch_id', $request->branch_id)->get()->pluck('name', 'id')->toArray();
            $departments = Department::where('branch_id', $request->branch_id)->get()->pluck('name', 'id')->toArray();
        }

        return response()->json($departments);
    }


    public function getLeaders(Request $request)
    {


        $leaders = Employee::join('users', 'employees.user_id', '=', 'users.id')->where('users.type', 'like', '%Team Leader%')->where(['employees.created_by' => \Auth::user()->creatorId(), 'employees.branch_id' => $request->branch_id, 'employees.department_id' => $request->department_id])->pluck('employees.name', 'employees.user_id')->toArray();

        return response()->json($leaders);
    }

    public function joiningletterPdf($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
        ];

        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterpdf', compact('joiningletter', 'employees'));
    }
    public function joiningletterDoc($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $joiningletter = JoiningLetter::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);



        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),

            'app_name' => env('APP_NAME'),
            'employee_name' => $employees->name,
            'address' => !empty($employees->address) ? $employees->address : '',
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'start_date' => !empty($employees->company_doj) ? $employees->company_doj : '',
            'branch' => !empty($employees->Branch->name) ? $employees->Branch->name : '',
            'start_time' => !empty($settings['company_start_time']) ? $settings['company_start_time'] : '',
            'end_time' => !empty($settings['company_end_time']) ? $settings['company_end_time'] : '',
            'total_hours' => $result,
            //

        ];
        // dd($obj);
        $joiningletter->content = JoiningLetter::replaceVariable($joiningletter->content, $obj);
        return view('employee.template.joiningletterdocx', compact('joiningletter', 'employees'));
    }
    public function ExpCertificatePdf($id)
    {
        $currantLang = \Cookie::get('LANGUAGE');
        if (!isset($currantLang)) {
            $currantLang = 'en';
        }
        $termination = Termination::where('employee_id', $id)->first();
        $experience_certificate = ExperienceCertificate::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        // dd($employees->salaryType->name);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff  = date_diff($date1, $date2);
        $duration = $diff->format("%a days");

        if (!empty($termination->termination_date)) {

            $obj = [
                'date' =>  \Auth::user()->dateFormat($date),
                'app_name' => env('APP_NAME'),
                'employee_name' => $employees->name,
                'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
                'duration' => $duration,
                'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',

            ];
        } else {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }


        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatepdf', compact('experience_certificate', 'employees'));
    }
    public function ExpCertificateDoc($id)
    {
        $currantLang = \Cookie::get('LANGUAGE');
        if (!isset($currantLang)) {
            $currantLang = 'en';
        }
        $termination = Termination::where('employee_id', $id)->first();
        $experience_certificate = ExperienceCertificate::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);
        $date1 = date_create($employees->company_doj);
        $date2 = date_create($employees->termination_date);
        $diff  = date_diff($date1, $date2);
        $duration = $diff->format("%a days");
        if (!empty($termination->termination_date)) {
            $obj = [
                'date' =>  \Auth::user()->dateFormat($date),
                'app_name' => env('APP_NAME'),
                'employee_name' => $employees->name,
                'payroll' => !empty($employees->salaryType->name) ? $employees->salaryType->name : '',
                'duration' => $duration,
                'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',

            ];
        } else {
            return redirect()->back()->with('error', __('Termination date is required.'));
        }

        $experience_certificate->content = ExperienceCertificate::replaceVariable($experience_certificate->content, $obj);
        return view('employee.template.ExpCertificatedocx', compact('experience_certificate', 'employees'));
    }
    public function NocPdf($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);


        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocpdf', compact('noc_certificate', 'employees'));
    }
    public function NocDoc($id)
    {
        $users = \Auth::user();

        $currantLang = $users->currentLanguage();
        $noc_certificate = NOC::where(['lang' =>   $currantLang, 'created_by' => \Auth::user()->creatorId()])->first();
        $date = date('Y-m-d');
        $employees = Employee::find($id);
        $settings = Utility::settings();
        $secs = strtotime($settings['company_start_time']) - strtotime("00:00");
        $result = date("H:i", strtotime($settings['company_end_time']) - $secs);


        $obj = [
            'date' =>  \Auth::user()->dateFormat($date),
            'employee_name' => $employees->name,
            'designation' => !empty($employees->designation->name) ? $employees->designation->name : '',
            'app_name' => env('APP_NAME'),
        ];

        $noc_certificate->content = NOC::replaceVariable($noc_certificate->content, $obj);
        return view('employee.template.Nocdocx', compact('noc_certificate', 'employees'));
    }

    private function prepareShiftsData($days, $from, $to, $employee)
    {
        $data = [];
        foreach ($days as $key => $day) {
            $data[] = ['day' => $day, 'from' => $from[$key], 'to' => $to[$key], 'employee_id' => $employee->id, 'user_id' => $employee->user_id];
        }
        return $data;
    }

    private function prepareemployeeShiftsDataforView($data)
    {
        $shifts = [];
        foreach ($data as $key => $day) {
            $shifts[] = ['day' => $day->day, 'from' => $day->from, 'to' => $day->to];
        }
        return $shifts;
    }

    ## Attendance ##
    public function attendance($id)
    {
        $attendance = new AttendanceEmployee();
        $attendance = $attendance->where('employee_id', $id);


        if (request()->has("from_date") && request()->get('from_date') != null) {
            $from = request()->get('from_date') . ' 00:00:00';
            if (request()->has("to_date") && request()->get('to_date') != null) {
                $to = request()->get('to_date') . ' 23:59:59';
            } else {
                $to = date('Y-m-d') . ' 23:59:59';
            }

            $attendance = $attendance->whereBetween('date', [$from, $to]);
        }

        $presences = $attendance->select('date', 'clock_in')->get();

        $leaves = $attendance->select('date', 'clock_out')->get();
        $overtime = $attendance->where('overtime', '!=', '00:00:00')->select('date', 'overtime')->get();

        $lates = AttendanceEmployee::where('employee_id', $id)->where('late', '!=', '00:00:00');

        if (request()->has("from_date") && request()->get('from_date') != null) {
            $from = request()->get('from_date') . ' 00:00:00';
            if (request()->has("to_date") && request()->get('to_date') != null) {
                $to = request()->get('to_date') . ' 23:59:59';
            } else {
                $to = date('Y-m-d') . ' 23:59:59';
            }

            $lates = $lates->whereBetween('date', [$from, $to]);
        }

        $lates = $lates->get();

        return view('employee.attendance', compact('presences', 'leaves', 'overtime', 'lates', 'id'));
    }

    public function importEmployeesPage()
    {
        return view('employee.import');
    }

    public function importemployees(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|file|mimes:xlsx,xls'
        ]);

        $rows = Excel::toCollection(new EmployeesImport(), $request->file);

        foreach ($rows as $row) {
            foreach ($row as $data) {
                if ($row[0] == $data) {
                    continue;
                }
                if ($row[1] == $data) {
                    continue;
                }
                $checkBranch = Branch::where('name', $data[13])->count();
                $checkDepartment = Department::where('name', $data[12])->count();
                $checkEmail = User::where('email', $data[4])->count();
                // $checkReportTo = User::where('email', $data[14])->count();

                if ($checkBranch == 0) {
                    return redirect()->back()->with('error', $data[1] . ' ' . $data[2] . __(' has error in the branch'));
                }
                if ($checkDepartment == 0) {
                    return redirect()->back()->with('error', $data[1] . ' ' . $data[2] . __(' has error in the department'));
                }
                if ($checkEmail > 0) {
                    return redirect()->back()->with('error', $data[1] . ' ' . $data[2] . __(' email found before'));
                }
            }
        }

        Excel::import(new EmployeesImport(), $request->file);

        return redirect(url('employee'))->with('success', __('successfully imported'));
    }
}
