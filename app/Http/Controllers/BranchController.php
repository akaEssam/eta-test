<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage branch')) {
            $branches = Branch::get()->map(function ($item) {
                if ((\Auth::user()->lang) == 'ar') {
                    $item['name'] = $item['name_ar'];
                }
                return $item;
            });


            return view('branch.index', compact('branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create branch')) {
            $employees = Employee::select('name', 'id', 'employee_id')->get();
            return view('branch.create')->with(['employees' => $employees]);
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create branch')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'branch_manager' => 'nullable',
                    'name_ar' => 'required',
                    'location_url' => 'nullable|url'

                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $branch             = new Branch();
            $branch->name       = $request->name;
            $branch->name_ar       = $request->name_ar;
            $branch->created_by = \Auth::user()->creatorId();
            $branch->name = $request->name;
            if ($request->has('branch_manager')) {
                $branch->manager_id = $request->branch_manager;
            } else {
                $branch->manager_id = 0;
            }

            if ($request->has('location_url') && !empty($request->location_url)) {
                $branch->location_url = $request->location_url;
                $locationData = $this->getLocationData($request->location_url);
                if (count($locationData)) {
                    $branch->longitude = $locationData['longitude'];
                    $branch->latitude = $locationData['latitude'];
                }
            }


            $branch->save();

            return redirect()->route('branch.index')->with('success', __('Branch  successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Branch $branch)
    {
        return redirect()->route('branch.index');
    }

    public function edit(Branch $branch)
    {
        if (\Auth::user()->can('edit branch')) {
            // if ($branch->created_by == \Auth::user()->creatorId()) {
            $employees = Employee::select('name', 'id', 'employee_id')->get();
            return view('branch.edit', compact('branch', 'employees'));
            // } else {
            //     return response()->json(['error' => __('Permission denied.')], 401);
            // }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, Branch $branch)
    {
        if (\Auth::user()->can('edit branch')) {
            // if ($branch->created_by == \Auth::user()->creatorId()) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'name_ar' => 'required',
                    'branch_manager' => 'nullable',
                    'location_url' => 'nullable|url'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $branch->name = $request->name;
            $branch->name_ar = $request->name_ar;
            if ($request->has('branch_manager')) {
                $branch->manager_id = $request->branch_manager;
            } else {
                $branch->manager_id = 0;
            }


            if ($request->has('location_url') && !empty($request->location_url)) {
                $branch->location_url = $request->location_url;
                $locationData = $this->getLocationData($request->location_url);
                if (count($locationData)) {
                    $branch->longitude = $locationData['longitude'];
                    $branch->latitude = $locationData['latitude'];
                }
            }

            $branch->save();

            return redirect()->route('branch.index')->with('success', __('Branch successfully updated.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(Branch $branch)
    {
        if (\Auth::user()->can('delete branch')) {
            // if ($branch->created_by == \Auth::user()->creatorId()) {
            $branch->delete();

            return redirect()->route('branch.index')->with('success', __('Branch successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getdepartment(Request $request)
    {

        if ($request->branch_id == 0) {
            $departments = Department::get()->pluck('name', 'id')->toArray();
        } else {
            $departments = Department::where('branch_id', $request->branch_id)->get()->pluck('name', 'id')->toArray();
        }

        return response()->json($departments);
    }

    public function getemployee(Request $request)
    {
        if (in_array('0', $request->department_id)) {
            $employees = Employee::get()->pluck('name', 'id')->toArray();
        } else {
            $employees = Employee::whereIn('department_id', $request->department_id)->get()->pluck('name', 'id')->toArray();
        }

        return response()->json($employees);
    }


    public static function getBranchesForCategory()
    {
        if (\Auth::user()->can('manage branch')) {
            $branches = Branch::get();

            return  self::formatData($branches);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    private static function formatData($data)
    {
        $temp = [];
        foreach ($data as $key => $value) {
            $temp[$value->id] = $value->name;
        }
        return $temp;
    }

    public function applyBranch($id)
    {

        $branch = Branch::find($id);

        if (!is_null($branch)) {
            session()->put('applyBranch', $id);
        } else {
            session()->forget('applyBranch');
        }
        return back();
    }

    function getLocationData($location_url)
    {
        $location_url = str_replace('//', '/', $location_url);
        $combined = explode('@', $location_url);
        if (count($combined) > 1) {
            $detailed = explode(',', $combined[1]);
            return [
                'longitude' => $detailed[1],
                'latitude' => $detailed[0],
            ];
        } else {
            return [];
        }
    }
}
