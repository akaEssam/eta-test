<?php

namespace App\Http\Controllers;

use App\Models\VacationGeneral;
use Illuminate\Http\Request;

class VacationGeneralController extends Controller
{

    public function index(Request $request)
    {

        if (\Auth::user()->can('manage employees Vacations General') || true) {
            if (in_array(\Auth::user()->type, ['Main', 'Hr manager'])) {
                $VacationGeneral = VacationGeneral::paginate(15);
            } else {
                $VacationGeneral = VacationGeneral::where('created_by', \Auth::user()->id)->paginate(15);
            }

            return view('vacationGeneral.index', compact('VacationGeneral'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('manage employees Vacations General') || true) {
            return view('vacationGeneral.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create employees Vacations General') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'days'  => 'required|numeric'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }



            $VacationGeneral = VacationGeneral::create(['title' => $request->title, 'created_by' => \Auth::user()->id, 'days' => $request->days]);

            return redirect()->route('vacationGeneral.index')->with(
                'success',
                'Vacation successfully created.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit employees Vacations') || true) {
            $VacationGeneral = VacationGeneral::find($id);
            return view('vacationGeneral.edit', compact('VacationGeneral'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {

        if (\Auth::user()->can('edit employees Vacations General') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'days'  => 'required|numeric'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $data = VacationGeneral::find($id);


            VacationGeneral::where('id', $id)->update(['title' => $request->title, 'days' => $request->days]);


            return redirect()->route('vacationGeneral.index')->with(
                'success',
                'Vacation successfully updated.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete employees Vacations General') || true) {

            VacationGeneral::where('id', $id)->delete();

            return redirect()->route('vacationGeneral.index')->with(
                'success',
                'Vacation successfully deleted.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
