<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use App\Models\eInvoiceTax;
use Illuminate\Http\Request;

class TaxesController extends Controller
{

    public function index()
    {
        $data =  eInvoiceTax::orderBy('id','desc')->simplePaginate(20);
        return view('eg_invoice.taxes.index', ['data' => $data]);
    }


    public function create()
    {
        return view('eg_invoice.taxes.add');
    }

    public function store(Request $request)
    {
        $data =  $this->validate($request, [
            "title_en" => "required",
            "title_ar" => "required"
        ]);
        $op = eInvoiceTax::create($data);
        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function edit($id)
    {
        $data = eInvoiceTax::find($id);
        return view('eg_invoice.taxes.edit', ['data' => $data]);
    }

    public function update(Request $request, $id)
    {

        $data =  $this->validate($request, [
            "title_en" => "required",
            "title_ar" => "required"
        ]);
        $op = eInvoiceTax::find($id)->update($data);
        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function destroy($id)
    {
        $op = eInvoiceTax::find($id)->delete();

        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }
}
