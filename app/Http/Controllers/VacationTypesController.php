<?php

namespace App\Http\Controllers;

use App\Models\VacationTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VacationTypesController extends Controller
{

    public function index(Request $request)
    {

        if (\Auth::user()->can('manage employees Vacations Types') || true) {
            if (in_array(\Auth::user()->type, ['Main', 'Hr manager'])) {
                $VacationsTypes = VacationTypes::paginate(15);
            } else {
                $VacationsTypes = VacationTypes::paginate(15);
            }

            return view('vacationTypes.index', compact('VacationsTypes'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('manage employees Vacations Types') || true) {
            return view('vacationTypes.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create employees Vacations Types') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'icon'  => 'required|image|mimes:png,jpg,png'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $fileNameToStore = null;
            if ($request->hasFile('icon')) {
                $extension = $request->file('icon')->getClientOriginalExtension();
                $fileNameToStore = rand(0, 99) . time() . '.' . $extension;
                $dir   = storage_path('uploads/VacationsTypes/');

                if (!file_exists($dir)) {
                    mkdir($dir, 0777, true);
                }
                $request->file('icon')->storeAs('uploads/VacationsTypes/', $fileNameToStore);
            }


            $VacationsTypes = VacationTypes::create(['title' => $request->title, 'created_by' => \Auth::user()->id , 'icon' => $fileNameToStore]);

            return redirect()->route('vacationTypes.index')->with(
                'success',
                'Vacation Type successfully created.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit employees Vacations') || true) {
             $VacationTypes = VacationTypes::find($id);
             return view('vacationTypes.edit', compact('VacationTypes'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {

        if (\Auth::user()->can('edit employees Vacations Types') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'icon'  => 'nullable|image|mimes:png,jpg,png'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

           $data =  VacationTypes::find($id);

            $fileNameToStore = null;
            if ($request->hasFile('icon')) {
                $extension = $request->file('icon')->getClientOriginalExtension();
                $fileNameToStore = rand(0, 99) . time() . '.' . $extension;
                $dir   = storage_path('uploads/VacationsTypes/'.$data->icon);

                if (!file_exists($dir)) {
                    mkdir($dir, 0777, true);
                }else{
                    unlink($dir);
                }
                $request->file('icon')->storeAs('uploads/VacationsTypes/', $fileNameToStore);
            }

            VacationTypes::where('id',$id)->update(['title' => $request->title , 'icon' => $fileNameToStore ]);


            return redirect()->route('vacationTypes.index')->with(
                'success',
                'Vacation successfully updated.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if ((\Auth::user()->can('delete employees Vacations Types') || true ) && $id > 9) {

            VacationTypes::where('id',$id)->delete();

            return redirect()->route('vacationTypes.index')->with(
                'success',
                'Vacation Type successfully deleted.'
            );
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
