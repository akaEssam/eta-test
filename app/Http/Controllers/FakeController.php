<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Vacation;
use App\Models\VacationTypes;
use Illuminate\Http\Request;
use DateTime;


class FakeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $employee = Employee::paginate(200)->through(function($item){
          $item['vacation_count'] =   Vacation::where(['type' => 1 , 'created_by' => $item->employee_id])->count();
           return $item;
        });


        return view('fake.index', ['data' => $employee]);
    }

    public function create($id)
    {
        return view('fake.create', ['employee_id' => $id]);
    }

    public function store(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'date'     => 'nullable|date|after_or_equal:today',
                'date_to'  => 'nullable|date|after_or_equal:date',
                'occasion' => 'nullable',
                'count'    => 'nullable',
            ]
        );

        $count = ($request->count)??1;

        $date = new DateTime('2023-01-01');

        for($i=0;$i<$count;$i++)
        {
            $Vacation = new Vacation();
            $Vacation->date  = $date->format('Y-m-d');
            $Vacation->end_date = $request->end_date?? $date->format('Y-m-d');
            $Vacation->occasion = $request->occasion ? $request->occasion : null;
            $Vacation->type = 1;
            $Vacation->status = 1;
            $Vacation->created_by = $request->employee_id;

            $date->modify('+1 day');

            $Vacation->save();
        }



        return redirect()->back()->with(
            'success', 'Vacation successfully created.'
        );    }
}
