<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use PhpOffice\PhpSpreadsheet\Calculation\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Kindy\EgyaptianEInvoice\Document\Document;
use Kindy\EgyaptianEInvoice\Document\DocumentInvoiceLine;
use Kindy\EgyaptianEInvoice\ETAInvoice;

class InvoicesController extends Controller
{


    public function __construct($table = 'invoice_settings', private $baseUrl = null, private $settings = null)
    {
        $this->baseUrl = 'https://api.preprod.invoicing.eta.gov.eg';
        $this->settings = DB::table($table)->pluck('value', 'key')->toArray();
    }

    # Login as a TaxPayer
    public function getToken()
    {
        // if (Cache::has('accessToken')) {
        //     $token = Cache::get('accessToken');
        // } else {
        $data =  [
            'grant_type' => 'client_credentials',
            'client_id' => $this->settings['eta_client_id'], //env('ETA_CLIENT_ID', '25efca64-1543-4462-b905-fc1610744309'),
            'client_secret' => $this->settings['eta_client_secret_one'], //env('ETA_CLIENT_SECRET', '91692730-28c4-4d73-b661-d93c61c7c346'),
            'scope' => 'InvoicingAPI',
        ];
        $response = Http::asForm()->post('https://id.preprod.eta.gov.eg/connect/token', $data);

        $token = $response->object()->access_token;

        //     Cache::put('accessToken', $token, 3600);
        // }
        return $token;
    }

    // public function index($type = 'I')
    // {
    //     $access_token = $this->getToken();

    //     $invoices = Http::withToken($access_token)->withHeaders([
    //         // 'PageSize' => 10,
    //         // 'PageNo' => 1,
    //     ])->get($this->baseUrl . '/api/v1.0/documents/recent')->collect();

    //     $invoices = collect($invoices['result'])->where('typeName', $type);
    //     $title = "";
    //     switch ($type) {
    //         case 'I':
    //             $title = __('Invoices');
    //             break;
    //         case 'C':
    //             $title = __('Credit Invoices');
    //             break;

    //         case 'D':
    //             $title = __('Debit Invoices');
    //             break;
    //     }

    //     return view('eg_invoice.invoices.index')->with([
    //         'data' => $invoices,
    //         'type' => 'I',
    //         'title' => $title
    //     ]);
    // }

    public function index($type = null)
    {
        $title = __('Invoices');
        $invoiceType = 'invoice';

        $branch = 1;
        if (Request()->has('branch')) {
            $branch = (Request()->branch == 'giza') ? 2 : 3;
        }


        switch ($type) {
            case 'credit':
                $title = __('Credit Invoices');
                $invoiceType = 'credit';
                break;

            case 'debit':
                $title = __('Debit Invoices');
                $invoiceType = 'debit';
                break;
        }

        // set invoice type to share it .
        session()->put('e_invoice_type', $invoiceType);
        session()->put('e_invoice_branch', $branch);

        $invoices = DB::table('eg_invoice_system')->where(['type' =>  $invoiceType, 'branch_id' => $branch])->paginate(15);
        return view('eg_invoice.invoices.index')->with([
            'data' => $invoices,
            'type' => $invoiceType,
            'title' => $title

        ]);
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $baseUrl = url('EG-Invoice/invoices');

        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);

        $items = $items instanceof Collection ?
            $items : Collection::make($items);

        $lap = new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            $options
        );

        if ($baseUrl) {
            $lap->setPath($baseUrl);
        }

        return $lap;
    }

    public function credit_invoices()
    {
        return $this->index('credit');
    }

    public function debit_invoices()
    {
        return $this->index('debit');
    }

    public function create()
    {
        $access_token = $this->getToken();
        $codes = Http::withToken($access_token)->get($this->baseUrl . '/api/v1.0/codetypes/requests/my?active=true&status=Approved');
        $gpc_codes = DB::table('gpc_codes')->get();
        $taxesMain = DB::table('categories')->get();

        return view('eg_invoice.invoices.create')->with([
            'title' => __('admin.addInvoice'),
            'codes' => $codes->collect(),
            'gpc_codes' => $gpc_codes,
            'taxesMain' => $taxesMain,
        ]);
    }



    public function submitdocument(Request $request)
    {
        try {
            $data =  array_merge($request->all(), ['quantity' => array_filter($request->quantity), 'price' => array_filter($request->price)]);
            $request =  new Request($data);

            # get version .
            if ($request->has('invoice_version') &&  !empty($request->invoice_version)) {
                $version = $request->invoice_version;
            } else {
                $version = 'v1.0';
            }
            $validator = \Validator::make(
                $request->all(),
                [
                    "client_type" => "required",
                    "clients" => "required",
                    "id" => "nullable",
                    "regionCity" => "required",
                    "street" => "required",
                    "buildingNumber" => "required",
                    "floor" => "required",
                    "room" => "required",
                    "landmark" => "required",
                    "additionalInformation" => "required",
                    "products_codes" => "required",
                    "quantity" => "required",
                    "price" => "required",
                    "productTypes" => 'required',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            # Login as a TaxPayer
            $access_token = $this->getToken();
            # Settings for Merchant
            $settings = $this->settings;
            # Set time zone and date of invoice issuance
            date_default_timezone_set('UTC');
            $issuance_date = Carbon::now()->format('Y-m-d\TH:i:s\Z');

            # Calc
            $totalSalesAmount = 0;
            $totalDiscountAmount = 0;
            $netAmount = 0;
            $totalNetAmount = 0;
            $taxTotals = 0;
            $extraDiscountAmount = 0;
            $totalItemsDiscountAmount = 0;
            $totalAmount = 0;
            $taxesArray = [];
            $totalTaxesArr = [];

            $productsCodes = $request->products_codes;
            if ($productsCodes[0] == null) {
                array_shift($productsCodes);
            }

            // Build the products array
            $count = count($productsCodes);
            $endOfArray = $productsCodes[$count - 1];

            $mainTax = $request->main_tax;

            $products = '[
            ';

            for ($i = 0; $i <= $count - 1; $i++) {
                $salesTotal = intval($request->quantity[$i]) * floatval($request->price[$i]);
                $discount =  floatval($request->discount[$i]);


                if ($request->productTypes[$i] == 'EGS') {
                    $code = Http::withToken($access_token)->get($this->baseUrl . '/api/v1.0/codetypes/requests/my?itemCode=' . $productsCodes[$i])->collect();
                }

                $netAmount = (floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100)));
                $totalNetAmount += $netAmount;

                $products .= '{
                "description": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['codeNameSecondaryLang'] : $productsCodes[$i]) . '",
                "itemType": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['codeTypeName'] : 'GS1') . '",
                "itemCode": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['itemCode']  : $productsCodes[$i]) . '",
                "unitType": "KGM",
                "quantity": ' . intval($request->quantity[$i]) . ',
                "internalCode": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['parentItemCode'] : $productsCodes[$i]) . '",
                "salesTotal": ' . floatval($salesTotal) . ',
                "valueDifference": ' . 0 . ',
                "totalTaxableFees": ' . 0 . ',
                "netTotal": ' . $netAmount . ',
                "itemsDiscount": ' . 0 . ',
                "unitValue": {
                    "currencySold": "EGP",
                    "amountEGP": ' . floatval($request->price[$i]) . '
                }';

                if ($request->has('apply_general_tax') && $request->apply_general_tax == 1) {
                    $taxTotals += (($salesTotal * ($request->GeneralTaxFees / 100)));
                }

                $taxTotals += (($salesTotal * ($request->sub_taxes_value[$i] / 100)));

                $subtax = DB::table('subcategories')->find($request->subtasksoptions[$i])->title_en;
                $totalTaxesArr[] = [
                    "taxType" => DB::table('categories')->find($mainTax[$i])->title_en,
                    "amount" => ($salesTotal - (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) * ($request->sub_taxes_value[$i] / 100),
                    "rate" =>  floatval($request->sub_taxes_value[$i]),
                    "subType" =>  $subtax
                ];


                $products .= ',
                "taxableItems": [' . json_encode($totalTaxesArr[$i]) . '
                ]';

                $products .= ',
                "discount": {
                    "rate": ' . floatval($request->discount[$i]) . ',
                    "amount": ' . (floatval($salesTotal) * (floatval($request->discount[$i]) / 100)) . '
                }';

                $totalItemsDiscountAmount += (floatval($salesTotal) * (floatval($request->discount[$i]) / 100));

                $products .= ',
                "total": ' . ((floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) + $totalTaxesArr[$i]['amount']) .
                    '}';

                $totalSalesAmount += intval($request->quantity[$i]) * floatval($request->price[$i]);

                $totalAmount += ((floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) + $totalTaxesArr[$i]['amount']);

                if ($productsCodes[$i] != $endOfArray) {
                    $products .= ',
                ';
                }
            }

            $products .= ']';

            $netAmount = floatval($totalSalesAmount) - floatval($totalDiscountAmount);

            $internalId = $this->generateInternalID();

            # Issuer Data
            $issuer = '{
            "address": {
                "branchID": "0",
                "country": "EG",
                "governate": "' . $settings[4]->value . '",
                "regionCity": "' . $settings[5]->value . '",
                "street": "' . $settings[6]->value . '",
                "buildingNumber": "' . $settings[7]->value . '",
                "postalCode": "' . $settings[12]->value . '",
                "floor": "' . $settings[8]->value . '",
                "room": "' . $settings[9]->value . '",
                "landmark": "' . $settings[10]->value . '",
                "additionalInformation": "' . $settings[11]->value . '"
            },
            "type": "B",
            "id": "' . $settings[15]->value . '",
            "name": "تيكس اكسبرت للبرمجيات"
            }';


            # Customer Data
            $customer = DB::table('e_invoice_customers')->find($request->clients);
            $receiver = '{
            "address": {
                "country": "EG",
                "governate": "Egypt",
                "regionCity": "' . $request->regionCity . '",
                "street": "' . $request->street . '",
                "buildingNumber": "' . $request->buildingNumber . '",
                "postalCode": "68030",
                "floor": "' . $request->floor . '",
                "room": "' . $request->room . '",
                "landmark": "' . $request->landmark . '",
                "additionalInformation": "' . $request->additionalInformation . '"
            },
            "type": "' . $request->client_type . '",
            "id": "' . $request->id . '",
            "name": "' . $customer->receiver_name . '"
            }';

            $totalTaxAmount = 0;
            $finalTaxes = [];
            foreach ($totalTaxesArr as  $key =>  $tax) {
                if ($key >=  2) {
                    break;
                }
                $totalTaxAmount += $tax['amount'];

                if (!count($finalTaxes)) {
                    $finalTaxes[] = [
                        "taxType" =>  $tax['taxType'],
                        "amount"  =>  $tax['amount']
                    ];
                } else {

                    foreach ($finalTaxes as $index => $value) {
                        if ($tax['taxType'] == $value['taxType']) {
                            $finalTaxes[$index] = [
                                "taxType" =>  $tax['taxType'],
                                "amount"  =>  $tax['amount'] + $value['amount']
                            ];
                        }
                    }
                }
            }

            $data = '{
            "documents": [
                {
                    "issuer": ' . $issuer . ',
                    "receiver": ' . $receiver . ',
                    "documentType": "I",
                    "documentTypeVersion": "0.9",
                    "dateTimeIssued": "' . $issuance_date . '",
                    "taxpayerActivityCode": "6209",
                    "internalID": "' . $internalId . '",
                    "purchaseOrderReference": "' . ($request->purchaseOrderReference ? $request->purchaseOrderReference : "") . '",
                    "purchaseOrderDescription": "' . ($request->purchaseOrderDescription ? $request->purchaseOrderDescription : "") . '",
                    "salesOrderReference": "' . ($request->salesOrderReference ? $request->salesOrderReference : "") . '",
                    "salesOrderDescription": "' . ($request->salesOrderDescription ? $request->salesOrderDescription : "") . '",
                    "proformaInvoiceNumber": "' . ($request->proformaInvoiceNumber ? $request->proformaInvoiceNumber : "") . '",
                    "payment": {
                        "bankName": "' . $request->bankName . '",
                        "bankAddress": "' . $request->bankAddress . '",
                        "bankAccountNo": "' . $request->bankAccountNo . '",
                        "bankAccountIBAN": "' . $request->bankAccountIBAN . '",
                        "swiftCode": "' . $request->swiftCode . '",
                        "terms": "' . $request->terms . '"
                    },
                    "delivery": {
                        "approach": "' . $request->approach . '",
                        "packaging": "' . $request->packaging . '",
                        "dateValidity": "' . $request->dateValidity . '",
                        "exportPort": "' . $request->exportPort . '",
                        "grossWeight": ' . ($request->grossWeight ? $request->grossWeight : 0.00) . ',
                        "netWeight": ' . ($request->netWeight ? $request->netWeight : 0.00) . ',
                        "terms": "' . $request->deliveryTerms . '"
                    },
                    "invoiceLines":
                    ' .  $products  . '
                ,
                "totalDiscountAmount": ' . floatval($totalItemsDiscountAmount) . ',
                "totalSalesAmount":' . floatval($totalSalesAmount) . ',
                "netAmount":  ' .  $totalNetAmount  . ',
                "taxTotals": ' . json_encode($finalTaxes) . ',
                "totalAmount": ' . (floatval($totalNetAmount) + $totalTaxAmount) . ',
                "extraDiscountAmount": ' . floatval($extraDiscountAmount) . ',
                "totalItemsDiscountAmount": ' . 0 . ',
                "signatures": [],
                "references": [],
                "taxpayerActivityCode": "6209"
                }
            ]
        }';

            $branch = session()->get('e_invoice_branch');

            $op =  DB::table('eg_invoice_system')->insert(["netAmount" => $totalNetAmount, "totalAmount" => (floatval($totalNetAmount) + $totalTaxAmount), "branch_id" => $branch, "invoice_body" => $data, "type" => session()->get('e_invoice_type')]);

            return redirect()->back()->with('success', __('Invoice successfully created.'));
        } catch (\Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            return redirect()->back()->with('error', __('An Error Try again & check log file.'));
        }
    }




    // public function submitdocument(Request $request)
    // {

    //     try {
    //         $data =  array_merge($request->all(), ['quantity' => array_filter($request->quantity), 'price' => array_filter($request->price)]);
    //         $request =  new Request($data);

    //         # get version .
    //         if ($request->has('invoice_version') &&  !empty($request->invoice_version)) {
    //             $version = $request->invoice_version;
    //         } else {
    //             $version = 'v1.0';
    //         }
    //         $this->validate($request, [
    //             "client_type" => "required",
    //             "clients" => "required",
    //             "id" => "nullable",
    //             "regionCity" => "required",
    //             "street" => "required",
    //             "buildingNumber" => "required",
    //             "floor" => "required",
    //             "room" => "required",
    //             "landmark" => "required",
    //             "additionalInformation" => "required",
    //             "products_codes" => "required",
    //             "quantity" => "required",
    //             "price" => "required",
    //             "productTypes" => 'required',
    //         ]);

    //         // if ($request->id !== null && strlen($request->id) !== 14) {
    //         //     dd($request->id);
    //         //     return back()->withErrors(__('admin.national_id_error'));
    //         // }

    //         # Login as a TaxPayer
    //         $access_token = $this->getToken();
    //         # Settings for Merchant
    //         $settings = $this->settings;
    //         # Set time zone and date of invoice issuance
    //         date_default_timezone_set('UTC');
    //         $issuance_date = Carbon::now()->format('Y-m-d\TH:i:s\Z');

    //         # Calc
    //         $totalSalesAmount = 0;
    //         $totalDiscountAmount = 0;
    //         $netAmount = 0;
    //         $totalNetAmount = 0;
    //         $taxTotals = 0;
    //         $extraDiscountAmount = 0;
    //         $totalItemsDiscountAmount = 0;
    //         $totalAmount = 0;
    //         $taxesArray = [];
    //         $totalTaxesArr = [];

    //         $productsCodes = $request->products_codes;
    //         if ($productsCodes[0] == null) {
    //             array_shift($productsCodes);
    //         }

    //         // Build the products array
    //         $count = count($productsCodes);
    //         $endOfArray = $productsCodes[$count - 1];

    //         $mainTax = $request->main_tax;
    //         //array_shift($mainTax);


    //         $products = '[
    //         ';

    //          for ($i = 0; $i <= $count - 1; $i++) {
    //             $salesTotal = intval($request->quantity[$i]) * floatval($request->price[$i]);
    //             $discount =  floatval($request->discount[$i]);


    //             if ($request->productTypes[$i] == 'EGS') {
    //                 $code = Http::withToken($access_token)->get($this->baseUrl . '/api/v1.0/codetypes/requests/my?itemCode=' . $productsCodes[$i])->collect();
    //             }

    //             $netAmount = (floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100)));
    //             $totalNetAmount += $netAmount;
    //             //  floatval($request->totalTaxableFees[$i]) floatval($request->valueDifferences[$i])
    //             $products .= '{
    //             "description": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['codeNameSecondaryLang'] : $productsCodes[$i]) . '",
    //             "itemType": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['codeTypeName'] : 'GS1') . '",
    //             "itemCode": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['itemCode']  : $productsCodes[$i]) . '",
    //             "unitType": "KGM",
    //             "quantity": ' . intval($request->quantity[$i]) . ',
    //             "internalCode": "' . ($request->productTypes[$i] == 'EGS' ? $code['result'][0]['parentItemCode'] : $productsCodes[$i]) . '",
    //             "salesTotal": ' . floatval($salesTotal) . ',
    //             "valueDifference": ' . 0 . ',
    //             "totalTaxableFees": ' . 0 . ',
    //             "netTotal": ' . $netAmount . ',
    //             "itemsDiscount": ' . 0 . ',
    //             "unitValue": {
    //                 "currencySold": "EGP",
    //                 "amountEGP": ' . floatval($request->price[$i]) . '
    //             }';




    //             # Apply General Taxes
    //             if ($request->has('apply_general_tax') && $request->apply_general_tax == 1) {
    //                 $taxTotals += (($salesTotal * ($request->GeneralTaxFees / 100)));
    //             }

    //             # Add All Tax Totals
    //             $taxTotals += (($salesTotal * ($request->sub_taxes_value[$i] / 100)));

    //             $subtax = DB::table('subcategories')->find($request->subtasksoptions[$i])->title_en;
    //             $totalTaxesArr[] = [
    //                 "taxType" => DB::table('categories')->find($mainTax[$i])->title_en,
    //                 "amount" => ($salesTotal - (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) * ($request->sub_taxes_value[$i] / 100),
    //                 "rate" =>  floatval($request->sub_taxes_value[$i]),
    //                 "subType" =>  $subtax
    //             ];


    //             $products .= ',
    //             "taxableItems": [' . json_encode($totalTaxesArr[$i]) . '
    //             ]';

    //             $products .= ',
    //             "discount": {
    //                 "rate": ' . floatval($request->discount[$i]) . ',
    //                 "amount": ' . (floatval($salesTotal) * (floatval($request->discount[$i]) / 100)) . '
    //             }';

    //             $totalItemsDiscountAmount += (floatval($salesTotal) * (floatval($request->discount[$i]) / 100));

    //             $products .= ',
    //             "total": ' . ((floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) + $totalTaxesArr[$i]['amount']) .
    //                 '}';

    //             $totalSalesAmount += intval($request->quantity[$i]) * floatval($request->price[$i]);

    //             $totalAmount += ((floatval($salesTotal) -  (floatval($salesTotal) * (floatval($request->discount[$i]) / 100))) + $totalTaxesArr[$i]['amount']);

    //             if ($productsCodes[$i] != $endOfArray) {
    //                 $products .= ',
    //             ';
    //             }
    //         }

    //         $products .= ']';

    //         $netAmount = floatval($totalSalesAmount) - floatval($totalDiscountAmount);

    //         $internalId = $this->generateInternalID();

    //         # Issuer Data
    //         $issuer = '{
    //         "address": {
    //             "branchID": "0",
    //             "country": "EG",
    //             "governate": "' . $settings[4]->value . '",
    //             "regionCity": "' . $settings[5]->value . '",
    //             "street": "' . $settings[6]->value . '",
    //             "buildingNumber": "' . $settings[7]->value . '",
    //             "postalCode": "' . $settings[12]->value . '",
    //             "floor": "' . $settings[8]->value . '",
    //             "room": "' . $settings[9]->value . '",
    //             "landmark": "' . $settings[10]->value . '",
    //             "additionalInformation": "' . $settings[11]->value . '"
    //         },
    //         "type": "B",
    //         "id": "' . $settings[15]->value . '",
    //         "name": "تيكس اكسبرت للبرمجيات"
    //         }';

    //         # Customer Data
    //         $customer = DB::table('e_invoice_customers')->find($request->clients);
    //         $receiver = '{
    //         "address": {
    //             "country": "EG",
    //             "governate": "Egypt",
    //             "regionCity": "' . $request->regionCity . '",
    //             "street": "' . $request->street . '",
    //             "buildingNumber": "' . $request->buildingNumber . '",
    //             "postalCode": "68030",
    //             "floor": "' . $request->floor . '",
    //             "room": "' . $request->room . '",
    //             "landmark": "' . $request->landmark . '",
    //             "additionalInformation": "' . $request->additionalInformation . '"
    //         },
    //         "type": "' . $request->client_type . '",
    //         "id": "' . $request->id . '",
    //         "name": "' . $customer->receiver_name . '"
    //         }';

    //         $totalTaxAmount = 0;
    //         $finalTaxes = [];
    //         foreach ($totalTaxesArr as  $key =>  $tax) {
    //             if ($key >=  2) {
    //                 break;
    //             }
    //             $totalTaxAmount += $tax['amount'];

    //             if (!count($finalTaxes)) {
    //                 $finalTaxes[] = [
    //                     "taxType" =>  $tax['taxType'],
    //                     "amount"  =>  $tax['amount']
    //                 ];
    //             } else {

    //                 foreach ($finalTaxes as $index => $value) {
    //                     if ($tax['taxType'] == $value['taxType']) {
    //                         $finalTaxes[$index] = [
    //                             "taxType" =>  $tax['taxType'],
    //                             "amount"  =>  $tax['amount'] + $value['amount']
    //                         ];
    //                     }
    //                 }
    //             }
    //         }

    //         // Build the data JSON sent to the ETA
    //         $DATA = '{
    //         "documents": [
    //             {
    //                 "issuer": ' . $issuer . ',
    //                 "receiver": ' . $receiver . ',
    //                 "documentType": "I",
    //                 "documentTypeVersion": "0.9",
    //                 "dateTimeIssued": "' . $issuance_date . '",
    //                 "taxpayerActivityCode": "6209",
    //                 "internalID": "' . $internalId . '",
    //                 "purchaseOrderReference": "' . ($request->purchaseOrderReference ? $request->purchaseOrderReference : "") . '",
    //                 "purchaseOrderDescription": "' . ($request->purchaseOrderDescription ? $request->purchaseOrderDescription : "") . '",
    //                 "salesOrderReference": "' . ($request->salesOrderReference ? $request->salesOrderReference : "") . '",
    //                 "salesOrderDescription": "' . ($request->salesOrderDescription ? $request->salesOrderDescription : "") . '",
    //                 "proformaInvoiceNumber": "' . ($request->proformaInvoiceNumber ? $request->proformaInvoiceNumber : "") . '",
    //                 "payment": {
    //                     "bankName": "' . $request->bankName . '",
    //                     "bankAddress": "' . $request->bankAddress . '",
    //                     "bankAccountNo": "' . $request->bankAccountNo . '",
    //                     "bankAccountIBAN": "' . $request->bankAccountIBAN . '",
    //                     "swiftCode": "' . $request->swiftCode . '",
    //                     "terms": "' . $request->terms . '"
    //                 },
    //                 "delivery": {
    //                     "approach": "' . $request->approach . '",
    //                     "packaging": "' . $request->packaging . '",
    //                     "dateValidity": "' . $request->dateValidity . '",
    //                     "exportPort": "' . $request->exportPort . '",
    //                     "grossWeight": ' . ($request->grossWeight ? $request->grossWeight : 0.00) . ',
    //                     "netWeight": ' . ($request->netWeight ? $request->netWeight : 0.00) . ',
    //                     "terms": "' . $request->deliveryTerms . '"
    //                 },
    //                 "invoiceLines":
    //                 ' .  $products  . '
    //             ,
    //             "totalDiscountAmount": ' . floatval($totalItemsDiscountAmount) . ',
    //             "totalSalesAmount":' . floatval($totalSalesAmount) . ',
    //             "netAmount":  ' .  $totalNetAmount  . ',
    //             "taxTotals": ' . json_encode($finalTaxes) . ',
    //             "totalAmount": ' . (floatval($totalNetAmount) + $totalTaxAmount) . ',
    //             "extraDiscountAmount": ' . floatval($extraDiscountAmount) . ',
    //             "totalItemsDiscountAmount": ' . 0 . ',
    //             "signatures": [],
    //             "references": [],
    //             "taxpayerActivityCode": "6209"
    //             }
    //         ]
    //     }';

    //         // URL
    //         $url = 'https://api.preprod.invoicing.eta.gov.eg/api/v1/documentsubmissions';

    //         // Response
    //         $response = Http::withToken($access_token)->acceptJson()->post($url, json_decode($DATA, 1));

    //         dd($response,$response->successful(),$response->collect());

    //         if ($response->successful() and $response->collect()->has('submissionId') and count($response['acceptedDocuments']) > 0) {
    //             $saveToDb = DB::table('invoice_submission')->insert([
    //                 'submission_id' => $response['submissionId'],
    //                 'uuid' => $response['acceptedDocuments'][0]['uuid'],
    //                 'internal_id' => $response['acceptedDocuments'][0]['internalId'],
    //                 'created_at' => date('Y-m-d H:i:s'),
    //             ]);

    //             $saveInvoiceDetails = DB::table('invoice_statistics')->insert([
    //                 'user_id' =>  $request->client_id,
    //                 'user_name' => $customer->receiver_name,
    //                 'invoice_id' => $response['acceptedDocuments'][0]['internalId'],
    //                 'product' =>  $products,
    //                 'totalDiscountAmount' =>  floatval($totalItemsDiscountAmount),
    //                 'totalSalesAmount' => floatval(number_format($totalSalesAmount, 2)),
    //                 'netAmount' => floatval($netAmount),
    //                 'totalAmount' => ((floatval($netAmount) - floatval($totalDiscountAmount)) + floatval($taxTotals)),
    //                 'extraDiscountAmount' => floatval($extraDiscountAmount),
    //                 'totalItemsDiscountAmount' =>  floatval($extraDiscountAmount),
    //                 'uuid' =>  $response['acceptedDocuments'][0]['uuid']
    //             ]);

    //              dd($response->successful(),$response,$response->collect(),$DATA);

    //             session()->flash('message', 'تم اضافة الفاتورة');
    //         } elseif (!$response->collect()->has('submissionId')) {


    //             session()->flash('error_message', 'حدث خطأ ما');
    //         } else {
    //             return redirect(aurl('404'));
    //         }
    //     } catch (\Exception $e) {
    //         dd($e->getMessage(), $e->getLine());
    //     }

    //     return response()->json(['success' => 'true']);
    //     // return redirect(aurl('eta/einvoice/allinvoices'));
    // }


    public function show($id)
    {

        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1/documents/' . $id . '/details';


        $document = Http::withToken($access_token)->get($url);

        # Get invoice from db
        $invoice =  DB::table('eg_invoice_system')->find($id);

        # Update is reviewed
        if ($invoice) {
            DB::table('eg_invoice_system')->where('id', $id)->update(['is_reviewed' => 1]);
        }

        $settings = DB::table('invoice_settings')->get();

        return view('eg_invoice.invoices.document')->with(['data' => $invoice, 'settings' => $settings, 'title' => __('Invoice Details')]);
        // return view('eg_invoice.invoices.details')->with(['data' => $document->object(), 'settings' => $settings, 'title' => __('Invoice Details')]);
    }

    public function cancelInvoice($invoiceUUID)
    {
        $access_token = $this->getToken();

        $url = $this->baseUrl . '/api/v1.0/documents/state/' . $invoiceUUID . '/state';

        $body = [
            "status" => "cancelled",
            "reason" => "some reason for cancelled document"
        ];

        $cancel = Http::withToken($access_token)->accept('application/json')->put($url, $body);
        if ($cancel->object()) {
            session()->flash('message', __('admin.invoice_cancelled'));
        } else {
            session()->flash('error_message', __('admin.error_happened'));
        }

        return redirect()->back();
    }

    public function rejectInvoice($invoiceUUID)
    {
        $access_token = $this->getToken();


        $url = $this->baseUrl . '/api/v1.0/documents/state/' . $invoiceUUID . '/state';

        $body = [
            "status" => "rejected",
            "reason" => "some reason for rejected document"
        ];

        $cancel = Http::withToken($access_token)->accept('application/json')->put($url, $body);

        if ($cancel->object()) {
            return redirect()->back()->with('success', __('Request successfully Occurred.'));
        } else {
            return redirect()->back()->with('error', __('Error Happened.'));
        }
    }

    public function declineCancel($invoiceUUID)
    {
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1.0/documents/state/' . $invoiceUUID . '/decline/cancelation';

        $decline = Http::withToken($access_token)->accept('application/json')->put($url, []);

        if ($decline->object()) {
            return redirect()->back()->with('success', __('Request successfully Occurred.'));
        } else {
            return redirect()->back()->with('error', __('Error Happened.'));
        }
        return redirect()->back();
    }

    public function declineReject($invoiceUUID)
    {
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1.0/documents/state/' . $invoiceUUID . '/decline/rejection';

        $decline = Http::withToken($access_token)->accept('application/json')->put($url);

        if ($decline->object()) {
            session()->flash('message', __('admin.rejection_declined'));
        } else {
            session()->flash('error_message', __('admin.error_happened'));
        }

        return redirect()->back();
    }

    public function getDocumnetSubmissions($submitionUUID)
    {
        $access_token = $this->getToken();

        $url = $this->baseUrl . '/api/v1.0/documentSubmissions/' . $submitionUUID;

        $params = ['PageSize' => 10, 'PageNo' => 1];
        $document = Http::withToken($access_token)->get($url, $params);

        return view('eg_invoice.invoices.documnetSubmession', ['data' => $document->object(), 'title' => __('Documnet Submession')]);
    }


    public function getDocumnetRecent()
    {
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1.0/documents/recent';

        $params = ['PageSize' => 10, 'PageNo' => 1];
        $document = Http::withToken($access_token)->get($url, $params);

        return  $document->object();
    }

    public function getDocumnetTypeRequest($pageSize, $pageNo)
    {
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1.0/documentPackages/requests';

        $params = ['PageSize' => $pageSize, 'PageNo' => $pageNo];
        $document = Http::withToken($access_token)->get($url, $params);

        return  $document->object();
    }

    public function getDocumnet($documentUUID)
    {
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1/documents';

        $document = Http::withToken($access_token)->get($url . '/' . $documentUUID . '/raw');

        return view('dashboard.eta.invoices.documentTypeRequestDetails', ['data' => $document->object()]);
    }

    public function getDocumnetPdf($documentUUID = "DSHF44G6Y5GXSXPG791B4MEG10")
    {
        return  response()->streamDownload(function () use ($documentUUID) {
            $access_token = $this->getToken();
            $url = $this->baseUrl . '/api/v1/documents/' . $documentUUID . '/pdf';

            $document = Http::accept('application/pdf')->withToken($access_token)->get($url);
            echo $document->getBody()->getContents();
        }, 'invoice.pdf');
    }


    public function generateInternalID()
    {
        $count = DB::table('invoice_submission')->get()->count();
        $internalId = $count + 1;
        return $internalId;
    }


    public function destroy($id)
    {
        $op = DB::table('eg_invoice_system')->where('id', $id)->delete();
        if ($op) {
            return redirect()->back()->with('success', __('Invoice successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function submitInvoice($id)
    {

        $access_token = $this->getToken();

        $url = 'https://api.preprod.invoicing.eta.gov.eg/api/v1/documentsubmissions';

        $invoice =  DB::table('eg_invoice_system')->find($id);

        // Response
        $response = Http::withToken($access_token)->acceptJson()->post($url, json_decode($invoice->invoice_body, 1));


        if ($response->successful() and $response->collect()->has('submissionId') and count($response['acceptedDocuments']) > 0) {
            $saveToDb = DB::table('invoice_submission')->insert([
                'submission_id' => $response['submissionId'],
                'uuid' => $response['acceptedDocuments'][0]['uuid'],
                'internal_id' => $response['acceptedDocuments'][0]['internalId'],
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            session()->flash('message', 'تم اضافة الفاتورة');
        } elseif (!$response->collect()->has('submissionId')) {


            session()->flash('error_message', 'حدث خطأ ما');
        } else {

            session()->flash('error_message', 'حدث خطأ ما');
        }

        return redirect()->back();
    }



    public function sendFixedItemInvoice(array $data)
    {

        $issuer = [
            "address" => [
                "branchID" => "0",
                "country" =>  "EG",
                "governate" => $this->settings['governate'] ?? "Cairo",
                "regionCity" => $this->settings['regionCity'] ?? "Nasr City",
                "street" => $this->settings['street'] ?? "Al Nasr Rd.",
                "buildingNumber" => $this->settings['buildingNumber'] ?? "10",
                "postalCode" => $this->settings['postalCode'] ?? "68030",
                "floor" => $this->settings['floor'] ?? "7",
                "room" => $this->settings['room'] ?? "709",
                "landmark" => $this->settings['landmark'] ?? "Akher Sa aa ",
                "additionalInformation" => $this->settings['additionalInformation'] ?? "May Buldings",
            ],
            "type" => "B",
            "id" => $this->settings['tax_register'] ?? "652785662",
            "name" => $this->settings['title'] ?? "تيكس اكسبرت للبرمجيات",
        ];


        $receiver = [

            "id" => "29805151234567",
            "type" => "P",
            "name" => $data['user_name'] ?? "Individual Customer",
            "address" => [
                "room" => "",
                "floor" => "",
                "street" => "",
                "country" => "EG",
                "landmark" => "",
                "governate" => "Egypt",
                "postalCode" => "68030",
                "regionCity" => "",
                "buildingNumber" => "",
                "additionalInformation" => ""
            ]
        ];


        // Normalize invoice date
        $date = new \DateTime(date('Y-m-d'));
        $utcNow = new \DateTime('now', new \DateTimeZone('UTC'));

        // If invoice date is in the future, use current UTC time
        if ($date > $utcNow) {
            $date = $utcNow;
        }

        $dateTimeIssued = $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');

        // Invoice lines
        $amount = floatval($data['invoice_subtotal']);
        $tax = floatval($data['tax']);
        $discount = floatval($data['discount'] ?? 0);
        $total = floatval($data['invoice_total']);

        // $invoiceLines = [[
        //     "total" => $total,
        //     "discount" => [
        //         "rate" => $discount > 0 ? round(($discount / $amount) * 100, 2) : 0,
        //         "amount" => $discount
        //     ],
        //     "itemCode" => $data['product_code'] ?? ($this->settings['product_code'] ??  'EG-100000053-10015'),
        //     "itemType" => $this->settings['product_type'] ??  'EGS',
        //     "netTotal" => $amount - $discount,
        //     "quantity" => 1,
        //     "unitType" => "KGM",
        //     "unitValue" => [
        //         "amountEGP" => $amount,
        //         "currencySold" => "EGP"
        //     ],
        //     "salesTotal" => $amount,
        //     "description" => $data['service'] ?? "Service Item",
        //     "internalCode" => $data['internal_code'] ?? "10000030",
        //     "taxableItems" => [[
        //         "rate" => $tax > 0 ? 14 : 0,
        //         "amount" => $tax,
        //         "subType" => "V001",
        //         "taxType" => "T1"
        //     ]],
        //     "itemsDiscount" => 0,
        //     "valueDifference" => 0,
        //     "totalTaxableFees" => 0
        // ]];

        // $invoice = [
        //     "issuer" => $issuer,
        //     "payment" => [
        //         "terms" => "",
        //         "bankName" => "",
        //         "swiftCode" => "",
        //         "bankAddress" => "",
        //         "bankAccountNo" => "",
        //         "bankAccountIBAN" => ""
        //     ],
        //     "delivery" => [
        //         "terms" => "",
        //         "approach" => "",
        //         "netWeight" => 0,
        //         "packaging" => "",
        //         "exportPort" => "",
        //         "grossWeight" => 0,
        //         "dateValidity" => ""
        //     ],
        //     "receiver" => $receiver,
        //     "netAmount" => $amount - $discount,
        //     "taxTotals" => [[
        //         "amount" => $tax,
        //         "taxType" => "T1"
        //     ]],
        //     "internalID" => "INV-" . $data['invoice_number'] . "-" . time(),
        //     "references" => [],
        //     "signatures" => [],
        //     "totalAmount" => $total,
        //     "documentType" => "I",
        //     "invoiceLines" => $invoiceLines,
        //     "dateTimeIssued" => $dateTimeIssued,
        //     "totalSalesAmount" => $amount,
        //     "documentTypeVersion" => "0.9",
        //     "extraDiscountAmount" => 0,
        //     "salesOrderReference" => "",
        //     "totalDiscountAmount" => $discount,
        //     "taxpayerActivityCode" => "6209",
        //     "proformaInvoiceNumber" => "",
        //     "salesOrderDescription" => "",
        //     "purchaseOrderReference" => "",
        //     "purchaseOrderDescription" => "",
        //     "totalItemsDiscountAmount" => 0
        // ];


        $document = new Document();
        $document->setIssuer($issuer)
            ->setReceiver($receiver)
            ->setDateTimeIssued($dateTimeIssued);
        $document->setPurchaseOrderReference(\Str::random(6));

        $invoiceLine = new DocumentInvoiceLine();
        $invoiceLine->setDescription($data['service'] ?? "Service Item")
            ->setInternalCode($data['internal_code'] ?? "10000030")
            ->setItemType($this->settings['product_type'] ??  'EGS')
            ->setItemCode($data['product_code'] ?? ($this->settings['product_code'] ??  'EG-100000053-10015'))
            ->setUnitType('KGM')
            ->setQuantity(1)
            ->setUnitValue('EGP', $amount)
            ->setDiscount($discount, ($discount > 0 ? round(($discount / $amount) * 100, 2) : 0))
            ->setTaxableItems('T1', $tax, ($tax > 0 ? 14 : 0), 'V001')
            ->setItemsDiscount(0)
            ->setTotal();

        $document->setInvoiceLine($invoiceLine);

        $document->setInternalID("INV-" . $data['invoice_number'] . "-" . time())->setTaxpayerActivityCode('6209')->calculate();

        if (isset($_POST['signature'])) {
            $document->setSignatures(
                [
                    [
                        'signatureType' => 'I',
                        'value' => $_POST['signature']
                    ]
                ]
            );

            $invoice = new ETAInvoice($config['client_id'], $config['client_secret'], 'uat');
            $finalDocument = [$document->toArray()];
            $documentSubmit = $invoice->submitDocument($finalDocument);
            echo $documentSubmit->acceptedDocuments[0]->uuid . '-' . $documentSubmit->acceptedDocuments[0]->longId . '-' . $documentSubmit->acceptedDocuments[0]->internalId;
        }



        // Send to ETA
        $token = $this->getToken();

        $response = Http::withToken($token)
            ->post($this->baseUrl . '/api/v1/documentsubmissions', [
                'documents' => [$invoice]
            ]);


        if (!$response->successful()) {
            return ['status' => false, 'data' => null, 'message' => $response->body()];
        }

        return ['status' => true, 'data' => $response->json()];
    }

    public function sendInvoice()
    {

        $issuer = [
            "address" => [
                "branchID" => "0",
                "country" =>  "EG",
                "governate" => $this->settings['governate'] ?? "Cairo",
                "regionCity" => $this->settings['regionCity'] ?? "Nasr City",
                "street" => $this->settings['street'] ?? "Al Nasr Rd.",
                "buildingNumber" => $this->settings['buildingNumber'] ?? "10",
                "postalCode" => $this->settings['postalCode'] ?? "68030",
                "floor" => $this->settings['floor'] ?? "7",
                "room" => $this->settings['room'] ?? "709",
                "landmark" => $this->settings['landmark'] ?? "Akher Sa aa ",
                "additionalInformation" => $this->settings['additionalInformation'] ?? "May Buldings",
            ],
            "type" => "B",
            "id" => $this->settings['tax_register'] ?? "652785662",
            "name" => $this->settings['title'] ?? "تيكس اكسبرت للبرمجيات",
        ];


        $receiver = [

            "id" => "29805151234567",
            "type" => "P",
            "name" => $data['user_name'] ?? "Individual Customer",
            "address" => [
                "room" => "",
                "floor" => "",
                "street" => "",
                "country" => "EG",
                "landmark" => "",
                "governate" => "Egypt",
                "postalCode" => "68030",
                "regionCity" => "",
                "buildingNumber" => "",
                "additionalInformation" => ""
            ]
        ];


        // Normalize invoice date
        $date = new \DateTime(date('Y-m-d'));
        $utcNow = new \DateTime('now', new \DateTimeZone('UTC'));

        // If invoice date is in the future, use current UTC time
        if ($date > $utcNow) {
            $date = $utcNow;
        }

        $dateTimeIssued = $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');

        // Invoice lines
        $amount = floatval(100);
        $tax = floatval(0);
        $discount = floatval(0);
        $total = floatval(100);

        $document = new Document();
        $document->setIssuer($issuer)
            ->setReceiver($receiver)
            ->setDateTimeIssued($dateTimeIssued);
        $document->setPurchaseOrderReference(\Str::random(6));

        $invoiceLine = new DocumentInvoiceLine();
        $invoiceLine->setDescription($data['service'] ?? "Service Item")
            ->setInternalCode($data['internal_code'] ?? "10000030")
            ->setItemType($this->settings['product_type'] ??  'EGS')
            ->setItemCode($data['product_code'] ?? ($this->settings['product_code'] ??  'EG-100000053-10015'))
            ->setUnitType('KGM')
            ->setQuantity(1)
            ->setUnitValue('EGP', $amount)
            ->setDiscount($discount, ($discount > 0 ? round(($discount / $amount) * 100, 2) : 0))
            ->setTaxableItems('T1', $tax, ($tax > 0 ? 14 : 0), 'V001')
            ->setItemsDiscount(0)
            ->setTotal();

        $document->setInvoiceLine($invoiceLine);

        $document->setInternalID("INV-" . "ABC" . "-" . time())->setTaxpayerActivityCode('6209')->calculate();


        return view('invoices', compact('document'));
        // if (isset($_POST['signature'])) {
        //     $document->setSignatures(
        //         [
        //             [
        //                 'signatureType' => 'I',
        //                 'value' => $_POST['signature']
        //             ]
        //         ]
        //     );

        //     $invoice = new ETAInvoice($config['client_id'], $config['client_secret'], 'uat');
        //     $finalDocument = [$document->toArray()];
        //     $documentSubmit = $invoice->submitDocument($finalDocument);
        //     echo $documentSubmit->acceptedDocuments[0]->uuid . '-' . $documentSubmit->acceptedDocuments[0]->longId . '-' . $documentSubmit->acceptedDocuments[0]->internalId;
        // }
    }
}
