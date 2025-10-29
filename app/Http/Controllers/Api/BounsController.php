<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Bouns;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BounsController extends Controller
{

    public function index($page = 0, $limit = 15)
    {
        $emp = Employee::where('user_id', auth()->id())->first();
        $employees = Employee::where('report_to', $emp->id)->pluck('employee_id')->toArray();

        $data = Bouns::with('branch', 'employee.user')->whereIn('employee_id', $employees);

        $count = $data->count();

        // $data->paginate(15);
        $data = $data->skip($page * $limit)->take($limit)->get()->map(function ($items) {
            $items['employee']['avatar'] = Storage::url($items->employee->user->avatar) ?? Storage::url('avatar.png');
            unset($items->employee->user);

            return $items;
        });

        // return response()->json(['data' => $data], 200);
        return response()->json([
            'data' => [
                'data' => $data,
                'current_page' => 1,
                'first_page_url' => "",
                'from' => 1,
                'next_page_url' => null,
                'path' => "",
                'per_page' => "15",
                'prev_page_url' => null,
                'to' => 1,
                'count' => $count
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'title'  => 'required',
                'days'   => 'nullable',
                'amount' => 'nullable',
                'employee_id' => 'required|exists:employees,employee_id'
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return response()->json(['errors' => $messages], 200);
        }

        $branchId = Employee::where('user_id', auth()->id())->first()->branch_id;

        Bouns::create(['title' => $request->title, 'employee_id' => $request->employee_id, 'days' => $request->days, 'amount' => $request->amount, 'created_by' => \Auth::user()->id, 'branch_id' => $branchId]);

        return response()->json(['success' => 'Bouns successfully created.'], 200);
    }

    public function update(Request $request, $id)
    {
        $Bouns = Bouns::find($id);
        if (!$Bouns)  return response()->json(['errors' => 'No bonus Founded With This Id'], 200);

        if ($Bouns->created_by == auth()->id()) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'title'  => 'required',
                    'days'   => 'nullable',
                    'amount' => 'nullable'
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return response()->json(['errors' => $messages], 200);
            }

            $branchId = Employee::where('user_id', auth()->id())->first()->branch_id;

            Bouns::where('id', $id)->update(['title' => $request->title,  'days' => $request->days, 'amount' => $request->amount, 'created_by' => \Auth::user()->id, 'branch_id' => $branchId]);

            return response()->json(['success' => 'Bouns successfully updated.'], 200);
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }
    }

    public function destroy($id)
    {
        $bouns = Bouns::find($id);

        if (!$bouns)  return response()->json(['errors' => 'No bonus Founded With This Id'], 200);

        $emp = Employee::where('user_id', auth()->id())->first();
        $employee_ids = Employee::where('report_to', $emp->id)->pluck('employee_id')->toArray();

        if (in_array($bouns->employee_id, $employee_ids)) {
            $bouns->delete();

            return response()->json(['success' => 'Bouns successfully deleted.'], 200);
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }
    }
}
