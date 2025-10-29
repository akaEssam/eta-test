<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Employee;
use Illuminate\Http\Request;

class DiscountController extends Controller
{

    public function index()
    {
        if (\Auth::user()->can('manage Discount')) {

            if (\Auth::user()->type == 'Hr manager') {
                $Discount = new Discount;
            } else {
                $Discount = Discount::where('created_by', '=', \Auth::user()->creatorId());
            }
            if (applyBranch()) {

                $Discount = $Discount->where('branch_id', applyBranch());
            }

            $Discount = $Discount->get();

            return view('discount.index', compact('Discount'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create Discount')) {

            if (applyBranch()) {
                $employees = Employee::where('branch_id', applyBranch())->pluck('name', 'id')->toArray();
            } else {
                $employees = Employee::where('created_by', \Auth::user()->creatorId())->pluck('name', 'id')->toArray();
            }

            return view('discount.create', ['employees' => $employees]);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create Discount')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title'  => 'required',
                    'days' => 'required',
                    'employee_id' => 'required|exists:employees,employee_id'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            Discount::create(['title' => $request->title, 'employee_id' => $request->employee_id, 'days' => $request->days, 'created_by' => \Auth::user()->creatorId(), 'branch_id' => applyBranch()]);

            return redirect()->route('Discount.index')->with('success', __('Discount successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show()
    {
        //
    }


    public function edit($id)
    {

        if (\Auth::user()->can('edit Discount')) {
            $discount = Discount::find($id);

            if (applyBranch()) {
                $employees = Employee::where('branch_id', applyBranch())->pluck('name', 'id')->toArray();
            } else {
                $employees = Employee::where('created_by', \Auth::user()->creatorId())->pluck('name', 'id')->toArray();
            }

            return view('discount.edit', compact('discount', 'employees'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit Discount')) {
            $Discount = Discount::find($id);
            if ($Discount->created_by == \Auth::user()->creatorId()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'title'  => 'required',
                        'days' => 'required'
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                Discount::where('id', $id)->update(['title' => $request->title,  'days' => $request->days,  'created_by' => \Auth::user()->creatorId(), 'branch_id' => applyBranch()]);


                return redirect()->route('Discount.index')->with('success', __('Discount successfully updated.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete Discount')) {
            $discount = Discount::find($id);
            if ($discount->created_by == \Auth::user()->creatorId()) {
                $discount->delete();

                return redirect()->route('Discount.index')->with('success', __('Discount successfully deleted.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
