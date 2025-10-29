<?php

namespace App\Http\Controllers\InvoiceApi\Api;

use App\Http\Controllers\Controller;
use App\Models\PackageApi;
use App\Models\PackageApi_downTown;
use App\Models\PackageApi_newGiza;
use Illuminate\Http\Request;

class PackageController extends Controller
{

    private $model;
    private $title = 'arkan';

    public function __construct(Request $request)
    {

        if ($request->has('branch')) {
            switch ($request->branch) {
                case 'giza':
                    $this->model = new PackageApi_newGiza();
                    $this->title = 'giza';
                    break;
                case 'downTown':
                    $this->model = new PackageApi_downTown();
                    $this->title = 'downTown';
                    break;
                default:
                    dd('Error In Branch. ');
            }
        } else {
            $this->model = new PackageApi();
        }

    }

    public function index(Request $request)
    {
        $page = $request->page ?? 0;
        $limit = $request->limit ?? 15;

        $count = $this->model::count();

        $data = $this->model::skip($page * $limit)->take($limit)->get();
        lgoApiStatistics('list package', $this->title);
        return response()->json(['message' => $data, 'count' => $count, 'page' => $page], 200);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name' => 'required',
            'active' => 'required',
            'type' => 'required',
        ]);

        $data = $this->model::create($request->all());
        if ($data) {
            $message = 'Raw Inserted';
            lgoApiStatistics('create package', $this->title);
        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('create package', $this->title,0);

        }

        return response()->json(['message' => $message], 200);
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name' => 'required',
            'active' => 'required',
            'type' => 'required',
        ]);
        $data = $request->except('branch');
        $data = $this->model::where('id', $id)->update($data);
        if ($data) {
            $message = 'Raw Updated';
            lgoApiStatistics('update package', $this->title);
        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('update package', $this->title,0);

        }

        return response()->json(['message' => $message], 200);
    }

    public function destroy($id)
    {
        $op = $this->model::where('id', $id)->delete();

        if ($op) {
            $message = __('Package successfully deleted.');
            lgoApiStatistics('delete package', $this->title);
        } else {
            $message = __('Try Again.');
            lgoApiStatistics('delete package', $this->title,0);

        }
        return response()->json(['message' => $message], 200);
    }
}
