<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\MeetingEmployee;
use Illuminate\Support\Facades\Validator;

class MeetingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($page = 0, $limit = 15)
    {
        $meetings = Meeting::with('creator')->orderBy('id', 'desc')->orderBy('time', 'desc')->where('date', '>=', '2023-05-01');

        $count = $meetings->count();

        $meetings = $meetings->skip($page * $limit)->take($limit)->get();

        // return response()->json(['data' => $meetings], 200);
        return response()->json([
            'data' => [
                'data' => $meetings,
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'required',
            'date' => 'required|after_or_equal:today',
            'time' => 'required',
            'note' => 'nullable',
            'purpose' => 'required',
            'with' => 'required',
            'number_of_hours' => 'required'
        ]);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return response()->json(['errors' => $messages], 401);
        }

        $user = Employee::firstWhere('user_id', auth()->id());
        $data = $validator->validated();;
        $data['branch_id'] = $user->branch_id;
        $data['department_id'] = $user->department_id;
        $data['employee_id'] = $user->id;
        $data['created_by'] = $user->id;

        $meeting = Meeting::create($data);

        // if ($meeting) {
        //     foreach ($request->with as $emp) {
        //         MeetingEmployee::create(['meeting_id' => $meeting->id, 'employee_id' => $emp]);
        //     }
        // }

        return response()->json(['success' => 'Meeting has been created'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
