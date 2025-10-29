<?php

namespace App\Http\Controllers;

use App\Http\Controllers\EG_Invoice\InvoicesController;
use App\Imports\ETAInvoiceImport;
use App\Models\Customer;
use App\Models\ETAInvoice;
use App\Models\ETAInvoiceProduct;
use App\Models\ProductServiceCategory;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ETAInvoiceController extends Controller
{
    public function index()
    {
        try {
            $query = new ETAInvoice;

            if (request()->filled('from_date')) {
                $query = $query->where('issue_date', '>=', request()->query('from_date'));
            }

            if (request()->filled('to_date')) {
                $query = $query->where('issue_date', '<=', request()->query('to_date'));
            }

            if (request()->filled('customer_id')) {
                $query = $query->where('customer_id', request()->query('customer_id'));
            }

            $invoices = $query->paginate(50)->appends(request()->query());

            $customers = Customer::get()->pluck('name', 'id');
            $customers->prepend(__('select'), '');

            $category = ProductServiceCategory::where('type', 1)->get()->pluck('name', 'id');
            $category->prepend(__('Select Category'), '');

            $branches = GetBranchesForMenu();

            return view('eta-invoices.index', compact('invoices', 'customers', 'category', 'branches'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function etaInvoiceImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx',
            'category_id' => 'required',
            'branch_id' => 'required'
        ]);

        try {
            $rawRows = Excel::toArray(ETAInvoiceImport::class, $request->file);

            if (count($rawRows)) {
                $inputs = [];
                $rows = $rawRows[0];
                foreach ($rows as $index => $row) {
                    if ($index == 0 || empty($row[2])) {
                        continue;
                    }

                    $date = date('Y') . '-' . Carbon::parse($row[0])->format('m-d');
                    $customer = Customer::query()->firstOrCreate(['name' => $row[2]]);

                    $invoiceData = [
                        'invoice_id'     => count($inputs) + 1,
                        'customer_id'    => $customer->id,
                        'status'         => 0,
                        'issue_date'     => $date,
                        'due_date'       => $date,
                        'category_id'    => $request->category_id,
                        'ref_number'     => $row[1],
                        'branch_id'      => $request->branch_id,
                        'customer_type'  => 1,
                        'created_by'     => \Auth::user()->creatorId(),
                        'internal_code'  => $row[1],
                        'products'       => [
                            'product_id'  => $row[7],
                            'quantity'    => 1,
                            'tax'         => round(($row[6] * 0.14 / 1.14), 2),
                            'discount'    => 0,
                            'price'       => round(($row[6] - ($row[6] * 0.14 / 1.14)), 2),
                            'description' => $row[3],
                            'product_name' => $row[3],
                            'tax_code' => null,
                            'product_code' => $row[8]
                        ]
                    ];

                    $inputs[] = $invoiceData;
                }
                // dd($inputs[0]);
                $chunckedInputs = array_chunk($inputs, 10);
                foreach ($chunckedInputs as $chunk) {
                    foreach ($chunk as $invoiceInput) {
                        DB::transaction(function () use ($invoiceInput) {
                            $invoiceProduct = $invoiceInput['products'];
                            unset($invoiceInput['products']);
                            $invoice = ETAInvoice::query()->create($invoiceInput);
                            $invoiceProduct['invoice_id'] = $invoice->id;
                            $invoiceProductRecord = ETAInvoiceProduct::query()->create($invoiceProduct);
                            $etaInvoiceData = [
                                'invoice_subtotal' => $invoiceProductRecord->price,
                                'tax' => $invoiceProductRecord->tax,
                                'discount' => 0,
                                'invoice_total' => round($invoiceProductRecord->price + $invoiceProductRecord->tax - $invoiceProductRecord->discount, 2),
                                'service' => $invoiceProductRecord->product_name,
                                'internal_code' => $invoice->internal_code,
                                'invoice_number' => $invoice->invoice_id,
                                'product_code' => $invoiceProductRecord->product_id

                            ];

                            $eGInvoice = new InvoicesController('invoice_settings');
                            $op = $eGInvoice->sendFixedItemInvoice($etaInvoiceData);

                            if ($op['status'] == true && $op['data']['submissionId']) {
                                ETAInvoice::where('id', $invoice->id)->update([
                                    'submission_id' => $op['data']['submissionId'],
                                    'internal_id' => $op['data']['acceptedDocuments'][0]['internalId'] ?? null,
                                    'submission_data' => json_encode($op['data'])
                                ]);
                            }
                        });
                        dd('invoice');
                    }
                    dd('test');
                }


                return redirect()->back()->with('success', __('Imported successfully'));
            } else {
                return redirect()->back()->withErrors(__('Empty file data'));
            }
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    function invoiceNumber()
    {
        $latest = ETAInvoice::latest('invoice_id')->first();
        if (!$latest) {
            return 1;
        }
        return $latest->invoice_id + 1;
    }
}
