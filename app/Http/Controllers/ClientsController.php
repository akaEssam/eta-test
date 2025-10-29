<?php

namespace App\Http\Controllers;

use App\Exports\ClientExport;
use App\Models\Client;
use App\Models\Customer;
use App\Models\CustomField;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->can('manage client')) {
            $client = Customer::query()->clients();
            if (applyBranch()) {
                $clients = $client->where('branch_id', applyBranch())->paginate(15);
            } else {
                $clients = $client->get();
            }

            return view('client.index', compact('clients'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (\Auth::user()->can('create client')) {
            $branches = GetBranchesForMenu();
            $customFields = CustomField::where('module', '=', 'customer')->get();

            return view('client.create', compact('customFields', 'branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (Auth::user()->can('create client')) {

            $rules = [
                'name' => 'required',
                'contact' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/',
                'email' => 'required|email|unique:clients',
                'client_type' => 'required',
                'tax_number' => 'nullable|required_if:client_type,B',
                'branch_id' => 'required'
            ];


            $validator = \Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->route('clients.index')->with('error', $messages->first());
            }

            $objCustomer    = \Auth::user();
            $creator        = User::find($objCustomer->creatorId());
            $total_customer = $objCustomer->countCustomers();


            $default_language          = DB::table('settings')->select('value')->where('name', 'default_language')->first();

            $customer                  = new Customer();
            $customer->customer_id     = $this->clientNumber();
            $customer->customer_type   = $request->client_type;
            $customer->name            = $request->name;
            $customer->contact         = $request->contact;
            $customer->email           = $request->email;
            $customer->tax_number      = $request->tax_number;
            $customer->created_by      = \Auth::user()->creatorId();
            $customer->billing_name    = $request->billing_name;
            $customer->billing_country = $request->billing_country;
            $customer->billing_state   = $request->billing_state;
            $customer->billing_city    = $request->billing_city;
            $customer->billing_phone   = $request->billing_phone;
            $customer->billing_zip     = $request->billing_zip;
            $customer->billing_additional_information = $request->billing_additional_information;
            $customer->billing_floor = $request->billing_floor;
            $customer->billing_landmark = $request->billing_landmark;
            $customer->billing_placework = $request->billing_address;

            $customer->shipping_name    = $request->shipping_name;
            $customer->shipping_country = $request->shipping_country;
            $customer->shipping_state   = $request->shipping_state;
            $customer->shipping_city    = $request->shipping_city;
            $customer->shipping_phone   = $request->shipping_phone;
            $customer->shipping_zip     = $request->shipping_zip;
            $customer->shipping_additional_information = $request->shipping_additional_information;
            $customer->shipping_floor = $request->shipping_floor;
            $customer->shipping_landmark = $request->shipping_landmark;
            $customer->shipping_placework = $request->shipping_address;
            $customer->branch_id = $request->branch_id;

            $customer->lang = !empty($default_language) ? $default_language->value : '';
            $customer->is_client = 1;
            $customer->save();
            CustomField::saveData($customer, $request->customField);

            //Twilio Notification
            $setting  = Utility::settings(\Auth::user()->creatorId());
            if (isset($setting['twilio_customer_notification']) && $setting['twilio_customer_notification'] == 1) {
                $msg = __("New Client created by") . ' ' . \Auth::user()->name . '.';
                Utility::send_twilio_msg($request->contact, $msg);
            }

            return redirect()->route('clients.index')->with('success', __('Client successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $id       = \Crypt::decrypt($id);
        $customer = Customer::find($id);

        return view('client.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (\Auth::user()->can('edit client')) {
            $customer              = Customer::find($id);
            $customer->customField = CustomField::getData($customer, 'customer');
            $branches = GetBranchesForMenu();
            $customFields = CustomField::where('module', '=', 'customer')->get();

            return view('client.edit', compact('customer', 'customFields', 'branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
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
        if (\Auth::user()->can('edit client')) {

            $rules = [
                'name' => 'required',
                'contact' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/',
            ];


            $validator = \Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('clients.index')->with('error', $messages->first());
            }

            $customer = Customer::query()->findOrFail($id);

            $customer->name             = $request->name;
            $customer->contact          = $request->contact;
            $customer->email           = $request->email;
            $customer->tax_number      = $request->tax_number;
            $customer->created_by       = \Auth::user()->creatorId();
            $customer->billing_name     = $request->billing_name;
            $customer->billing_country  = $request->billing_country;
            $customer->billing_state    = $request->billing_state;
            $customer->billing_city     = $request->billing_city;
            $customer->billing_phone    = $request->billing_phone;
            $customer->billing_zip      = $request->billing_zip;
            $customer->billing_address  = $request->billing_address;
            $customer->shipping_name    = $request->shipping_name;
            $customer->shipping_country = $request->shipping_country;
            $customer->shipping_state   = $request->shipping_state;
            $customer->shipping_city    = $request->shipping_city;
            $customer->shipping_phone   = $request->shipping_phone;
            $customer->shipping_zip     = $request->shipping_zip;
            $customer->shipping_address = $request->shipping_address;
            $customer->save();

            CustomField::saveData($customer, $request->customField);

            return redirect()->route('clients.index')->with('success', __('Client successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (\Auth::user()->can('delete client')) {
            $customer = Customer::query()->findOrFail($id);
            $customer->delete();

            return redirect()->route('clients.index')->with('success', __('Client successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function export()
    {
        $name = 'client_' . date('Y-m-d i:h:s');
        $data = Excel::download(new ClientExport(), $name . '.xlsx');
        ob_end_clean();

        return $data;
    }

    private function clientNumber()
    {
        $latest = Customer::latest()->first();
        if (!$latest) {
            return 1;
        }

        return $latest->customer_id + 1;
    }
}
