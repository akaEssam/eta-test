<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CustomerController extends Controller
{

    public function index()
    {
        if (\Auth::user()->can('manage customer')) {
            $customers = DB::table('e_invoice_customers')->get();

            return view('eg_invoice.customer.index', compact('customers'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create customer')) {

            return view('eg_invoice.customer.create', ['userType' => $this->getUsersType()]);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create customer')) {

            $rules = [
                'client_type' => 'required',
                'receiver_name' => 'required'
            ];

            $validator = \Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->route('einvoice.customer.index')->with('error', $messages->first());
            }

            $data = $request->except(['_token']);

            $data = array_merge($data, ['created_by' => \Auth::user()->creatorId()]);

            DB::table('e_invoice_customers')->insert($data);

            //Twilio Notification
            $setting  = Utility::settings(\Auth::user()->creatorId());
            if (isset($setting['twilio_customer_notification']) && $setting['twilio_customer_notification'] == 1) {
                $msg = __("New Customer created by") . ' ' . \Auth::user()->name . '.';
                Utility::send_twilio_msg($request->contact, $msg);
            }

            return redirect()->route('einvoice.customer.index')->with('success', __('Customer successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show($ids)
    {
        $id  = \Crypt::decrypt($ids);
        $customer = DB::table('e_invoice_customers')->where('id', $id)->get()->first();
        $customer = (array)$customer;
        return view('eg_invoice.customer.show', compact('customer'));
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit customer')) {
            $customer  = DB::table('e_invoice_customers')->where('id', $id)->get()->first();
            return view('eg_invoice.customer.edit', ['customer' => $customer, 'userType' => $this->getUsersType()]);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit customer')) {

            $rules = [
                'client_type' => 'required',
                'receiver_name' => 'required'
            ];

            $validator = \Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('einvoice.customer.index')->with('error', $messages->first());
            }

            $data = $request->except(['_token', '_method']);

            $data = array_merge($data, ['created_by' => \Auth::user()->creatorId()]);

            DB::table('e_invoice_customers')->where('id', $id)->update($data);

            return redirect()->route('einvoice.customer.index')->with('success', __('Customer successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {

        if (\Auth::user()->can('delete customer')) {
            // $customer = DB::table('e_invoice_customers')->where('id', $id)->get()->first();

            // if ($customer->created_by == \Auth::user()->creatorId()) {
                DB::table('e_invoice_customers')->where('id', $id)->delete();

                return redirect()->route('einvoice.customer.index')->with('success', __('Customer successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getUsersType()
    {
        return [
            "0" =>  __('Choose Option'),
            "C" =>  __('Company'),
            "P" =>  __('Person'),
            "F" =>  __('Foreigner')
        ];
    }

}
