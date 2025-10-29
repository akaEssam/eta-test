<?php

namespace App\Http\Controllers\InvoiceApi;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceApi;
use App\Models\InvoiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;


class InvoiceController extends Controller
{
    //
    public function fetchInvoiceData()
    {
        set_time_limit(900000);
        $response = Http::asForm()->get('https://arkan.lemonzestapps.com/api/get-invoices')->collect();

        foreach ($response['content'] as $key => $value) {

                InvoiceApi::create($value);
                // $data = Invoice::create([
                //     'invoice_id'       =>  $value['bill_invoiceid'],
                //     'customer_id'      =>  $value['bill_clientid'],
                //     'issue_date'       =>  $value['bill_date'],
                //     'due_date'         =>  $value['bill_due_date'],
                //     'send_date'        =>  $value['bill_created'],
                //     'category_id'      =>  $value['bill_categoryid'],
                //     'ref_number'       =>  '',
                //     'status'           =>  $this->mapInvoiceStatus($value['bill_status']),
                //     'shipping_display' =>  '',
                //     'discount_apply'   =>  $value['bill_discount_type'],
                //     'created_by'       =>  $value['bill_creatorid'],
                // ]);

                // InvoiceProduct::create([
                //     'invoice_id'  => $data->id,
                //     'product_id'  => $value['plan_id'],
                //     'quantity'    => 1,
                //     'tax'         => $value['bill_tax_total_amount'],
                //     'discount'    => $value['bill_discount_amount'],
                //     'price'       => $value['bill_subtotal'],
                //     'description' => ''
                // ]);

        }
    }

    public function index()
    {
        $data =  InvoiceApi::orderBy('id','desc')->simplePaginate(20);
        return view('invoiceApi.index', ['data' => $data]);
    }

    public function create()
    {
        $plans = app(PlanController::class)->getPlans();
        $customers = app(ClientController::class)->getClients();
        return view('invoiceApi.add', ['customers' => $customers, 'plans' => $plans]);
    }

    public function store(Request $request)
    {
        // $data = $this->validate($request, [
        //     'bill_invoiceid' => 'required|numeric|unique:invoiceapi,bill_invoiceid',
        //     'bill_clientid'  => 'required|numeric',
        //     'plan_id'        => 'required',
        // ]);

            $validator = \Validator::make(
                $request->all(), [
             'bill_invoiceid' => 'required|numeric|unique:invoiceapi,bill_invoiceid',
            'bill_clientid'  => 'required|numeric',
            'plan_id'        => 'required',
                               ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }
        $requestData = $request->except('_token');
        $data = array_merge($requestData,$data);

        $op = InvoiceApi::create($data);

        if ($op) {
            return redirect()->back()->with('success', __('Invoice successfully Added.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function edit($id)
    {
        $data = InvoiceApi::where('bill_invoiceid', $id)->get()->first();
        $plans = app(PlanController::class)->getPlans();
        return view('invoiceApi.edit', ['data' => $data, 'plans' => $plans]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->except(['_token', '_method']);

        $op = InvoiceApi::where('bill_invoiceid', $id)->update($data);
        if ($op) {
            return redirect()->back()->with('success', __('Invoice successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function destroy($id)
    {
        $op = InvoiceApi::where('bill_invoiceid', $id)->delete();

        if ($op) {
            return redirect()->back()->with('success', __('Invoice successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }


    private function mapInvoiceStatus(string $status): int
    {

        $status = strtolower($status);
        switch ($status) {
            case 'cancelled':
                $mappedValue = 0;
                break;
            case 'paid':
                $mappedValue = 4;
                break;
            default:
                $mappedValue = 0;
        }
        return $mappedValue;
    }

     public function show($id)
    {
        $id   = Crypt::decrypt($id);
        $data = InvoiceApi::where('bill_invoiceid', $id)->get()->first();

        return view('invoiceApi.view', ['invoice' => $data]);
    }
}
