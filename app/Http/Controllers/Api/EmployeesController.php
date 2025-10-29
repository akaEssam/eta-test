<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Imports\EmployeesImport;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

class EmployeesController extends Controller
{
    public function getBranches()
    {
        $branches = Branch::select('id', 'name')->get();
        return response()->json(['data' => $branches], 200);
    }

    public function getBranchDepartments($branchId)
    {
        $departments = Department::where('branch_id', $branchId)->select('id', 'name')->get();
        return response()->json(['data' => $departments], 200);
    }

    public function store(Request $request)
    {
        if (strtolower(auth()->user()->type) == "hr manager") {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'name_ar' => 'required',
                'email' => 'required|unique:users,email',
                'branch_id' => 'required',
                'department_id' => 'required',
                'role_id' => 'nullable'
            ]);

            if ($validator->fails()) {
                return response()->json(['error', $validator->getMessageBag()], 401);
            }

            $data = $request->all();
            $data['password'] = Hash::make("0000");

            if ($request->has('role_id') && $request->role_id != null && $request->role_id != '') {
                $role = Role::where('id', $request->role_id)->first();
                if ($role) {
                    $role = $role->name;
                } else {
                    $role = "Employee";
                }
            } else {
                $role = "Employee";
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make("0000"),
                'type' => $role,
                'lang' => 'en',
                'created_by' => \Auth::user()->creatorId(),
            ]);

            if ($user) {
                $user->assignRole($role);

                if (strtolower($role) != 'employee') {
                    $is_teamleader = 1;
                } else {
                    $is_teamleader = 1;
                }

                $employee = Employee::create(
                    [
                        'user_id' => $user->id,
                        'name' => $request->name,
                        'email' => $request['email'],
                        'password' => Hash::make("0000"),
                        'employee_id' => $this->employeeNumber(),
                        'branch_id' => $request->branch_id,
                        'department_id' => $request->department_id,
                        'name_ar' => $request['name_ar'],
                        'is_teamleader' => $is_teamleader,
                    ]
                );

                if ($user && $employee) {
                    return response()->json(['success' => __('Employee  successfully created.')]);
                } else {
                    return response()->json(['error', __('Some error occur, sorry for inconvenient')]);
                }
            }
        } else {
            return response()->json(['error' => __("Access Denied")], 200);
        }
    }

    public function storeExcel(Request $request)
    {
        if (strtolower(auth()->user()->type) == "hr manager") {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|mimes:xls,xlsx',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->getMessageBag()]);
            }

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
                    $checkReportTo = User::where('email', $data[14])->count();

                    if ($checkBranch == 0) {
                        return response()->json(['error' => $data[1] . ' ' . $data[2] . __(' has error in the branch')], 200);
                    }
                    if ($checkReportTo == 0) {
                        return response()->json(['error' => $data[1] . ' ' . $data[2] . __(' has error in the reporting to')], 200);
                    }
                    if ($checkDepartment == 0) {
                        return response()->json(['error' => $data[1] . ' ' . $data[2] . __(' has error in the department')], 200);
                    }
                    if ($checkEmail > 0) {
                        return response()->json(['error' => $data[1] . ' ' . $data[2] . __(' email found before')], 200);
                    }
                }
            }

            Excel::import(new EmployeesImport(), $request->file);

            return response()->json(['success' => __('Successfully Imported')], 200);
        } else {
            return response()->json(['error' => __("Access Denied")], 200);
        }
    }

    public function searchEmployees(Request $request)
    {
        if (auth()->user()->type == 'Team Leader' || GetEmployee(auth()->id())->is_teamleader || auth()->user()->type != 'employee') {
            if (strlen($request->term) > 0) {
                $term = $request->term;

                $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('name', 'like', '%' . $term . '%')->orWhere('name_ar', 'like', '%' . $term . '%')->orWhere('email', 'like', '%' . $term . '%')->get()->map(function ($data) {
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

                return response()->json(['data' => $employees], 200);
            }
        } else {
            return response()->json(['error' => __('Access denied')], 200);
        }
    }

    public function branchManagerEmployees()
    {
        $branchesId = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->pluck('id')->toArray();
        $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('branch_id', $branchesId)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);


            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function branchManagerEmployeesWithSubs()
    {
        $branchesId = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->pluck('id')->toArray();
        $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('branch_id', $branchesId)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);

            $employeesReportToEmployee = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('report_to', $employee->id)->get()->map(function ($employee) {
                $timeShifts = [];
                if ($employee['work_type'] == 1) {
                    $timeShifts = ['shifts'];
                    $employee['work_type'] = "Fixed Hours";
                } else {
                    $timeShifts = ['from', 'to'];
                    $data['work_type'] = "Dynamic Hours";
                }
                $employee['id'] = $employee->employee_id;

                $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
                foreach ($deletedIndexes as $index) {
                    unset($employee[$index]);
                }

                $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
                unset($employee->user);

                return $employee;
            });
            $employee['sub_employees'] = $employeesReportToEmployee;

            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function getRoles()
    {
        $roles = Role::where('name', '!=', 'Main')->select('id', 'name')->get();
        return response()->json(['data' => $roles]);
    }

    public function salesManagerEmployees()
    {
        $userIds = User::whereIn('type', ['Sales', 'Operations'])->pluck('id')->toArray();
        $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);


            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function operationsManagerEmployees()
    {
        $userIds = User::whereIn('type', ['Operations'])->pluck('id')->toArray();
        $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);


            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function fitnessManagerEmployees()
    {
        $userIds = User::whereIn('type', ['Fitness'])->pluck('id')->toArray();
        $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);


            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function GetMyEmployees($type, $page = 0, $limit = 10)
    {
        switch ($type) {
            case 1: // Branch Manager
                $branchesId = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->pluck('id')->toArray();
                $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('branch_id', $branchesId)->where('user_id', '!=', auth()->id())->skip($page * $limit)->take($limit)->get();
                break;

            case 2: // Sales Manager
                $userIds = User::whereIn('type', ['Sales', 'Operations'])->pluck('id')->toArray();
                $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->where('user_id', '!=', auth()->id())->skip($page * $limit)->take($limit)->get();
                break;

            case 3: // Operations Manager
                $userIds = User::whereIn('type', ['Operations'])->pluck('id')->toArray();
                $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->where('user_id', '!=', auth()->id())->skip($page * $limit)->take($limit)->get();
                break;

            case 4: // Fitness Manager
                $userIds = User::whereIn('type', ['Fitness'])->pluck('id')->toArray();
                $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('user_id', $userIds)->where('user_id', '!=', auth()->id())->skip($page * $limit)->take($limit)->get();
                break;

            default:
                break;
        }

        $employees = $employees->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);


            return $employee;
        });

        return response()->json(['data' => $employees], 200);
    }

    public function GetMyEmployeesWithSubs()
    {
        $type = auth()->user()->type;
        $toHideIds = Employee::whereIn('employee_id', [102, 105, 12, 13, 31, 32, 81, 82, 83])->pluck('user_id')->toArray();

        $findBranchesTOManager = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->count();

        if ($findBranchesTOManager && !in_array($type, ['Hr manager', 'Fitness Manager', 'Operations Manager', 'Sales Manager', 'Team Leader'])) {
            $branchesId = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->pluck('id')->toArray();
            $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('branch_id', $branchesId)->whereNotIn('user_id', $toHideIds);

            if (request()->has('name') && request()->get('name') != '' && request()->get('name') != null) {
                $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
            }

            $employees = $employees->get();
        } else {
            switch ($type) {

                case 'Branch Manager': // Branch Manager
                    $branchesId = Branch::where('manager_id', GetEmployee(auth()->id())->employee_id)->pluck('id')->toArray();
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('branch_id', $branchesId)->whereNotIn('user_id', $toHideIds);

                    if (request()->has('name') && request()->get('name') != '' && request()->get('name') != null) {
                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;

                case 'Sales Manager': // Sales Manager
                    $userIds = User::whereIn('type', ['Sales', 'Operations'])->pluck('id')->toArray();
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('user_id', $userIds)->whereNotIn('user_id', $toHideIds);

                    if (request()->has('name') && request()->get('name') != '' && request()->get('name') != null) {
                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;

                case 'Operations Manager': // Operations Manager
                    $userIds = User::whereIn('type', ['Operations'])->pluck('id')->toArray();
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('user_id', $userIds)->whereNotIn('user_id', $toHideIds);

                    if (request()->has('name') && request()->get('name') != '' && request()->get('name') != null) {
                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;

                case 'Fitness Manager': // Fitness Manager
                    $userIds = User::whereIn('type', ['Fitness'])->pluck('id')->toArray();
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('user_id', $userIds)->whereNotIn('user_id', $toHideIds);

                    if (request()->has('name') && request()->get('name') != '' && request()->get('name') != null) {
                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;

                case 'Hr manager': // HR Manager
                    $userIds = User::pluck('id')->toArray();
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->whereIn('user_id', $userIds)->whereNotIn('user_id', $toHideIds);

                    if (request()->has('name') && request('name') != '' && request('name') != null) {
                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;
                default:
                    $employees = Employee::with('shifts', 'branch', 'department.manager', 'user')->where('user_id', '!=', auth()->id())->where('report_to', GetEmployee(auth()->user()->id)->id);


                    if (request()->has('name') && request('name') != '' && request('name') != null) {

                        $employees = $employees->where('name', 'like', '%' . request()->get('name')  . '%');
                    }

                    $employees = $employees->get();
                    break;
            }
        }

        $reportToIds = [];

        $employees = $employees->each(function ($employee) use ($reportToIds) {
            # Get Id
            array_push($reportToIds, $employee->id);

            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);

            return $employee;
        });


        $employeesReportToEmployee = Employee::with('shifts', 'branch', 'department.manager', 'user')->whereIn('report_to', $reportToIds)->get()->map(function ($employee) {
            $timeShifts = [];
            if ($employee['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $employee['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $employee['id'] = $employee->employee_id;

            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($employee[$index]);
            }

            $data['avatar'] = Storage::url($employee->user->avatar) ?? Storage::url('avatar.png');
            unset($employee->user);

            return $employee;
        });

        $employees = $employees->merge($employeesReportToEmployee);

        return response()->json([
            'data' => [
                'data' => $employees,
                'current_page' => 1,
                'first_page_url' => "",
                'from' => 1,
                'next_page_url' => null,
                'path' => "",
                'per_page' => "15",
                'prev_page_url' => null,
                'to' => 1,
                'count' => count($employees)
            ]
        ], 200);
    }

    function employeeNumber()
    {
        $latest = Employee::orderByDesc('id')->first();

        if (!$latest) {
            return 1;
        }

        return $latest->employee_id + 1;
    }
}
