<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VacationGeneral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicVacationsController extends Controller
{
    public function index($page = 0, $limit = 15)
    {
        $data = VacationGeneral::select('id', 'title', 'days');
        $count  = $data->count();
        $data = $data->skip($page * $limit)->take($limit)->get();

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
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'days' => 'required|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag(),
            ], 400);
        }

        $data = $request->all();
        $data['created_by'] = auth()->id();

        $vacation = VacationGeneral::create($data);

        if ($vacation) {
            return response()->json(['success' => __("Data Added")], 200);
        } else {
            return response()->json(['success' => __("Permission Denied")], 400);
        }
    }
}
