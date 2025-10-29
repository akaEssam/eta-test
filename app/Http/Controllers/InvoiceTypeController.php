<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountLatestSubType;
use App\Models\ChartOfAccountSubType;
use App\Models\InvoiceType;
use Illuminate\Http\Request;

class InvoiceTypeController extends Controller
{
    public function index()
    {
        // if (\Auth::user()->can('manage invoice types')) {
        $types = InvoiceType::get();
        return view('invoice-types.index')->with('types', $types);
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }


    public function create()
    {
        // if (\Auth::user()->can('create invoice types')) {
        $accounts = ChartOfAccount::get()->pluck('name', 'id');
        $accounts->prepend(__('Select Account'), '');
        return view('invoice-types.create', compact('accounts'));
        // } else {
        //     return response()->json(['error' => __('Permission denied.')], 401);
        // }
    }

    public function store(Request $request)
    {
        // if (\Auth::user()->can('create invoice types')) {
        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required|max:20',
                'from_account' => 'required|exists:chart_of_accounts,id|different:to_account',
                'to_account' => 'required|exists:chart_of_accounts,id|different:from_account'
            ],
            [],
            [
                'from_account' => __('From Account'),
                'to_account' => __('To Account')
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }

        $invoiceType = new InvoiceType();
        $invoiceType->name = $request->name;
        $invoiceType->from_account = $request->from_account;
        $invoiceType->to_account = $request->to_account;
        $invoiceType->save();

        return redirect()->route('invoice-types.index')->with('success', __('Created'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function show(InvoiceType $tax)
    {
        return redirect()->route('invoice-types.index');
    }


    public function edit(InvoiceType $invoiceType)
    {
        // if (\Auth::user()->can('edit invoice types')) {

        $accounts = ChartOfAccount::get()->pluck('name', 'id');
        $accounts->prepend(__('Select Account'), '');

        return view('invoice-types.edit', compact('invoiceType', 'accounts'));
        // } else {
        //     return response()->json(['error' => __('Permission denied.')], 401);
        // }
    }


    public function update(Request $request, InvoiceType $invoiceType)
    {
        // if (\Auth::user()->can('edit invoice types')) {
        // if($tax->created_by == \Auth::user()->creatorId())
        // {
        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required|max:20',
                'from_account' => 'required|exists:chart_of_accounts,id|different:to_account',
                'to_account' => 'required|exists:chart_of_accounts,id|different:from_account'
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $invoiceType->name = $request->name;
        $invoiceType->from_account = $request->from_account;
        $invoiceType->to_account = $request->to_account;
        $invoiceType->save();

        return redirect()->route('invoice-types.index')->with('success', __('updatedDone'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function destroy(InvoiceType $invoiceType)
    {
        // if (\Auth::user()->can('delete invoice types')) {

        $invoiceType->delete();

        return redirect()->route('invoice-types.index')->with('success', __('deleted'));
        // } else {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }
}
