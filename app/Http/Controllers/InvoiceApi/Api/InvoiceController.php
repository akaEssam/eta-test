<?php

namespace App\Http\Controllers\InvoiceApi\Api;

use App\Http\Controllers\Controller;
use App\Models\InvoiceApi;
use App\Models\InvoiceApi_downTown;
use App\Models\InvoiceApi_newGiza;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    private $model;
    private $title = 'arkan';

    public function __construct(Request $request)
    {

        if ($request->has('branch')) {
            switch ($request->branch) {
                case 'giza':
                    $this->model = new InvoiceApi_newGiza();
                    $this->title = 'giza';
                    break;
                case 'downTown':
                    $this->model = new InvoiceApi_downTown();
                    $this->title = 'downTown';
                    break;
                default:
                    dd('Error In Branch. ');
            }
        } else {
            $this->model = new InvoiceApi();
        }
    }

    public function index(Request $request)
    {
        $page  = $request->page ?? 0;
        $limit = $request->limit ?? 15;
        $count = $this->model::count();
        $data = $this->model::skip($page * $limit)->take($limit)->get();
        lgoApiStatistics('list Invoice', $this->title);
        return response()->json(['message' => $data, 'count' => $count, 'page' => $page], 200);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'bill_invoiceid' => 'required|numeric|unique:' . $this->model->getTable() . ',bill_invoiceid',
            'bill_clientid'  => 'required|numeric',
            'plan_id'        => 'required',
        ]);

        $data = $this->model::create($request->all());
        if ($data) {
            $message =  'Raw Inserted';
            lgoApiStatistics('create Invoice', $this->title);
        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('create Invoice', $this->title,0);

        }
        return response()->json(['message' => $message], 200);
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('branch');

        $data = $this->model::where('bill_invoiceid', $id)->update($data);
        if ($data) {
            $message =  'Raw Updated';
            lgoApiStatistics('update Invoice', $this->title);
        } else {
            $message = 'Error Try Again';
            lgoApiStatistics('update Invoice', $this->title,0);

        }
        return response()->json(['message' => $message], 200);
    }

    public function destroy($id)
    {
        $op = $this->model::where('bill_invoiceid', $id)->delete();

        if ($op) {
            $message =  __('Invoice successfully deleted.');
            lgoApiStatistics('destroy Invoice', $this->title);
        } else {
            $message =  __('Try Again.');
            lgoApiStatistics('destroy Invoice', $this->title,0);
        }
        return response()->json(['message' => $message], 200);
    }
}
