<?php

namespace App\Http\Controllers;

use App\Models\Bouns;
use App\Models\Employee;
use Illuminate\Http\Request;

class BounsController extends Controller
{

    public function index()
    {
        if (\Auth::user()->can('manage Bouns')    ) {
            $Bouns = Bouns::where('created_by', '=', \Auth::user()->creatorId());

            if (applyBranch()) {

                $Bouns = $Bouns->where('branch_id', applyBranch());
            }

            $Bouns = $Bouns->get();

            return view('bouns.index', compact('Bouns'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create Bouns')    ) {

            if (applyBranch()) {
                $employees = Employee::where('branch_id', applyBranch())->pluck('name','id')->toArray();
            } else {
                $employees = Employee::where('created_by', \Auth::user()->creatorId())->pluck('name','id')->toArray();
            }


            return view('bouns.create',['employees' => $employees ]);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create Bouns')    ) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title'  => 'required',
                    'days'   => 'required',
                    'amount' => 'required',
                    'employee_id' => 'required|exists:employees,employee_id'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            Bouns::create(['title' => $request->title, 'employee_id' => $request->employee_id, 'days' => $request->days, 'amount' => $request->amount, 'created_by' => \Auth::user()->creatorId(), 'branch_id' => applyBranch()]);

            return redirect()->route('Bounes.index')->with('success', __('Bouns successfully created.'));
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

        if (\Auth::user()->can('edit Bouns')    ) {
            $bouns = Bouns::find($id);

            if (applyBranch()) {
                $employees = Employee::where('branch_id', applyBranch())->pluck('name','id')->toArray();
            } else {
                $employees = Employee::where('created_by', \Auth::user()->creatorId())->pluck('name','id')->toArray();
            }

            return view('bouns.edit', compact('bouns','employees'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit Bouns')    ) {
            $Bouns = Bouns::find($id);
            if ($Bouns->created_by == \Auth::user()->creatorId()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'title'  => 'required',
                        'days'   => 'required',
                        'amount' => 'required'
                     ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                Bouns::where('id', $id)->update(['title' => $request->title,  'days' => $request->days, 'amount' => $request->amount, 'created_by' => \Auth::user()->creatorId(), 'branch_id' => applyBranch()]);


                return redirect()->route('Bounes.index')->with('success', __('Bouns successfully updated.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete Bouns')    ) {
            $bouns = Bouns::find($id);
            if ($bouns->created_by == \Auth::user()->creatorId()) {
                $bouns->delete();

                return redirect()->route('Bounes.index')->with('success', __('Bouns successfully deleted.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
