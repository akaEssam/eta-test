<?php

namespace App\Http\Controllers\InvoiceApi\Api;

use App\Http\Controllers\Controller;
use App\Models\PlansApi;
use App\Models\PlansApi_downTown;
use App\Models\PlansApi_newGiza;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    private $model;
    private $title = 'arkan';

    public function __construct(Request $request)
    {

        if ($request->has('branch')) {
            switch ($request->branch) {
                case 'giza':
                    $this->model = new PlansApi_newGiza();
                    $this->title = 'giza';

                    break;
                case 'downTown':
                    $this->model = new PlansApi_downTown();
                    $this->title = 'downTown';
                    break;
                default:
                    dd('Error In Branch. ');
            }
        } else {
            $this->model = new PlansApi();
        }
    }

    public function index(Request $request)
    {
        $page  = $request->page ?? 0;
        $limit = $request->limit ?? 15;

        $count = $this->model::count();

        $data = $this->model::skip($page * $limit)->take($limit)->get();
        lgoApiStatistics('list plan', $this->title);

        return response()->json(['message' => $data, 'count' => $count, 'page' => $page], 200);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name' => 'required',
            'package_id' => 'required',
            'price' => 'required',
            'duration_type' => 'required',
            'duration' => 'required'
        ]);

        $data = $this->model::create($request->all());
        if ($data) {
            $message =  'Raw Inserted';
            lgoApiStatistics('create plan', $this->title);

        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('create plan', $this->title,0);

        }

        return response()->json(['message' => $message], 200);
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name' => 'required',
            'package_id' => 'required',
            'price' => 'required',
            'duration_type' => 'required',
            'duration' => 'required'
        ]);
        $data = $request->except('branch');
        $data = $this->model::where('id', $id)->update($data);
        if ($data) {
            $message =  'Raw Updated';
            lgoApiStatistics('update plan', $this->title);
        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('update plan', $this->title,0);

        }

        return response()->json(['message' => $message], 200);
    }

    public function destroy($id)
    {
        $op = $this->model::where('id', $id)->delete();

        if ($op) {
            $message =  __('Plan successfully deleted.');
            lgoApiStatistics('delete plan', $this->title);
        } else {
            $message =  __('Try Again.');
            lgoApiStatistics('delete plan', $this->title,0);

        }

        return response()->json(['message' => $message], 200);
    }
}
