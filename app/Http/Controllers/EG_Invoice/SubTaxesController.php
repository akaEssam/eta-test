<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use App\Models\eInvoiceSubTax;
use Illuminate\Http\Request;

class SubTaxesController extends Controller
{

    public function index(Request $request)
    {
        $data =  eInvoiceSubTax::where('category_id', $request->id)->orderBy('id', 'desc')->simplePaginate(20);
        # Set Main Tax To Session .
        session()->put('tax_id', $request->id);
        return view('eg_invoice.sub_taxes.index', ['data' => $data]);
    }

    public function create()
    {
        return view('eg_invoice.sub_taxes.add');
    }

    public function store(Request $request)
    {
        $data =  $this->validate($request, [
            "title_en" => "required",
            "title_ar" => "required"
        ]);

        $data['category_id'] = session()->get('tax_id');

        $op = eInvoiceSubTax::create($data);
        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function edit($id)
    {
        $data = eInvoiceSubTax::find($id);
        return view('eg_invoice.sub_taxes.edit', ['data' => $data]);
    }

    public function update(Request $request, $id)
    {

        $data =  $this->validate($request, [
            "title_en" => "required",
            "title_ar" => "required"
        ]);

        $data['category_id'] = session()->get('tax_id');

        $op = eInvoiceSubTax::find($id)->update($data);
        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function destroy($id)
    {
        $op = eInvoiceSubTax::find($id)->delete();

        if ($op) {
            return redirect()->back()->with('success', __('Tax successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }
    public function show()
    {
    }
}
