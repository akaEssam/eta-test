<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage department')) {
            if (\Auth::user()->type == "Hr manager") {
                $departments = Department::get();
            } else {
                $departments = Department::get();
            }

            return view('department.index', compact('departments'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create department')) {
            $branch = Branch::get()->pluck('name', 'id');
            $manager_ids = Department::where('manager_id', '!=', 0)->get()->pluck('manager_id')->toArray();
            // $leaders = User::whereNotIn('id', $manager_ids)->where('is_active', 1)->where('type', 'Team Leader')->get()->pluck('name', 'id');
            $leaders = Employee::whereNotIn('user_id', $manager_ids)->get()->pluck('name', 'user_id');

            return view('department.create', compact('branch', 'leaders'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create department')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'branch_id' => 'nullable',
                    'name'      => 'required|max:20',
                    //    'manager_id' => 'required'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }


            if ($request->all_branchs == null) {
                $department             = new Department();
                $department->branch_id  = $request->branch_id;
                $department->name       = $request->name;
                $department->manager_id = 0;
                $department->created_by = \Auth::user()->creatorId();
                $department->save();
            } else {
                $branchs = Branch::get()->pluck('name', 'id');
                foreach ($branchs as $key => $value) {
                    $department             = new Department();
                    $department->branch_id  = $key;
                    $department->name       = $request->name;
                    $department->manager_id = 0;
                    $department->created_by = \Auth::user()->creatorId();
                    $department->save();
                }
            }

            return redirect()->route('department.index')->with('success', __('Department  successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Department $department)
    {
        return redirect()->route('department.index');
    }

    public function edit(Department $department)
    {
        if (\Auth::user()->can('edit department')) {
            if ($department->created_by == \Auth::user()->creatorId()) {
                $branch = Branch::get()->pluck('name', 'id');

                $manager_ids = Department::where('manager_id', '!=', 0)->where('manager_id', '!=', $department->manager_id)->pluck('manager_id')->toArray();
                // $leaders = User::whereNotIn('id', $manager_ids)->where('type', 'Team Leader')->where('is_active', 1)->get()->pluck('name', 'id');
                $leaders = Employee::whereNotIn('user_id', $manager_ids)->get()->pluck('name', 'user_id');

                return view('department.edit', compact('department', 'branch', 'leaders'));
            } else {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, Department $department)
    {

        if (\Auth::user()->can('edit department')) {
            if ($department->created_by == \Auth::user()->creatorId()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'branch_id' => 'required',
                        'name' => 'required|max:20',
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $department->branch_id = $request->branch_id;
                $department->name      = $request->name;
                $department->manager_id = $request->manager_id;
                if ($request->is_empty !== null) {
                    $department->manager_id = 0;
                }

                $department->save();

                # Make employee manager if not after assigned as a branch manager
                $updateEmployee = Employee::where('user_id', $request->manager_id)->update(['is_top_management' => 1]);

                return redirect()->route('department.index')->with('success', __('Department successfully updated.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($department)
    {
        // dd($department);
        if (\Auth::user()->can('delete department')) {
            // if ($department->created_by == \Auth::user()->creatorId()) {
            // $department->delete();
            $delete = Department::where('id', $department)->delete();

            return redirect()->route('department.index')->with('success', __('Department successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }



    public function getDpartmentByBranch($branch_id)
    {
        $departmnets = Department::where('branch_id', $branch_id)->pluck('id', 'name')->toArray();

        $data = '';
        foreach ($departmnets as $key => $value) {
            $data .= '<option value = ' . $value . '>' . $key . '</option>';
        }
        return $data;
    }
}
