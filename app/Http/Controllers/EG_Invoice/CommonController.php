<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CommonController extends Controller
{
    public function __construct(private $baseUrl = null)
    {
        $this->baseUrl = 'https://api.preprod.invoicing.eta.gov.eg';
    }

    # Login as a TaxPayer
    public function getToken()
    {

        if (Cache::has('accessToken')) {
            $token = Cache::get('accessToken');
        } else {
            $settings = DB::table('settings')->get();

            $data =  [
                'grant_type' => 'client_credentials',
                'client_id' => 'bf9ab794-9439-4171-a546-c4fc13aedb20',
                'client_secret' => '199c8e61-66f5-4139-a764-e907cf0969d1',
                'scope' => 'InvoicingAPI',
            ];
            $response = Http::asForm()->post('https://id.preprod.eta.gov.eg/connect/token', $data);

            $token = $response->object()->access_token;

            Cache::put('accessToken', $token, 3600);
        }

        return $token;
    }

    ////////////////////////////////////////////////////////////////////////////
    # Get Document Types
    public function getDocumentTypes()
    {
        $access_token = $this->getToken();
        $body = json_encode([
            "documentTypeCodeName" => "creditupdated",
            "namePrimaryLang" => "CreditEn",
            "nameSecondaryLang" => "CreditAr",
            "descriptionPrimaryLang" => "Des-creditEn",
            "descriptionSecondaryLang" => "Des-creditAr",
            "activeFrom" => "2020-06-09T07:38:54.836Z"
        ]);

        $getDocuments = Http::withToken($access_token)->withBody($body, 'application/json')->accept('application/json')->get(
            'https://api.preprod.invoicing.eta.gov.eg/api/v1/documenttypes'
        );

        return collect($getDocuments->object());
    }

    # Get Single Document Type
    public function getSingleDocumentType()
    {
        $access_token = $this->getToken();

        $getDocuments = Http::withToken($access_token)->get(
            $this->baseUrl . '/api/v1/documenttypes/' . 1
        );

        return collect($getDocuments->object());
    }

    # Get Document Type Version
    public function getDocumnetTypeVersion()
    {
        $body = [
            "documentTypeID" => 1,
            "documentTypeVersionID" => 1
        ];

        $response = Http::withToken($this->getToken())
            ->accept('application/json')
            ->get($this->baseUrl . '/api/v1/documenttypes', $body);
        return $response;
    }

    # Get Notification
    public function getNotification()
    {
        $body = [
            "pageSize" => 10,
            "pageNo" => 1,
            "dateFrom" => "2022-01-30T13:15:00Z",
            "dateTo" => "2022-02-1T13:15:00Z",
            "type" => "",
            "language" => "ar",
            "status" => "",
            "channel" => ""
        ];

        $response = Http::withToken($this->getToken())
            ->accept('application/json')
            ->get($this->baseUrl . '/api/v1/notifications/taxpayer', $body);
        return $response;
    }


    # All Codes from ETA
    public function searchCodeUsage()
    {
        $params = [];

        $params['Ps'] = 100;
        $params['Pn'] = 1;
        $params['OrdDir'] = "Descending";
 
        # Code Activity
        if (
            request()->has('active') and request()->get('active') !== null and
            request()->get('active') !== 'none'
        ) {
            $params['active'] = request()->get('active');
        }

        # Code Status
        if (
            request()->has('status') and request()->get('status') !== null and
            request()->get('status') !== 'none'
        ) {
            $params['status'] = request()->get('status');
        }

        # Product Code
        if (
            request()->has('itemCode') and request()->get('itemCode') !== null and
            request()->get('itemCode') !== 'none'
        ) {
            $params['itemCode'] = request()->get('itemCode');
        }

        # Product Name
        if (
            request()->has('codeName') and request()->get('codeName') !== null and
            request()->get('codeName') !== 'none'
        ) {
            $params['codeName'] = request()->get('codeName');
        }

        # Product Description
        if (
            request()->has('CodeDescription') and request()->get('CodeDescription') !== null and
            request()->get('CodeDescription') !== 'none'
        ) {
            $params['CodeDescription'] = request()->get('CodeDescription');
        }

        # Login as a TaxPayer
        $access_token = $this->getToken();

        $url = $this->baseUrl . '/api/v1.0/codetypes/requests/my';

        # Get Codes
        $getCodes = Http::withToken($access_token)->get($url, $params);

        $codes = $getCodes->collect();
 
        return view('eg_invoice.index')->with('codes', $codes['result']);
    }

    # Add Code page
    public function getCreateEGSCodePage()
    {
        $gpc_codes = DB::table('gpc_codes')->get();

        return view('eg_invoice.create')->with(['codes' => $gpc_codes]);
    }

    # Save code to ETA
    public function createCodeUsage(Request $request)
    {
        # Validate code data
        $data = $this->validate($request, [
            'codeType' => 'required',
            'parentCode' => 'required',
            'itemCode' => 'required',
            'codeName' => 'required',
            'codeNameAr' => 'required',
            'activeFrom' => 'required',
            'activeTo' => 'required',
            'description' => 'nullable',
            'descriptionAr' => 'nullable',
            'requestReason' => 'nullable'
        ]);

        # Finalize code data
        $data['itemCode'] = 'EG-652785662-' . $request->itemCode;
        $data['activeFrom'] = $request->activeFrom . 'T00:00:00.000';

        if ($request->filled('activeTo')) {
            $data['activeTo'] = $request->activeTo . 'T00:00:00.000';
        } else {
            $data['activeTo'] = null;
        }

        # Login as a TaxPayer
        $access_token = $this->getToken();

        # Add code data to items sent to server
        $data =  ['items' => [$data]];

        # Post code to server
        $getDocuments = Http::withToken($access_token)->post(
            $this->baseUrl . '/api/v1.0/codetypes/requests/codes',
            $data
        );
         $response = $getDocuments->collect();

         if (count($response['failedItems']) > 0) {
            $message =  $getDocuments['failedItems'][0]['errors'][0];
            Log::error($message);
            return redirect()->back()->with('error', $message );
        }
        return redirect()->back()->with('success', __('Codes successfully created.'));

    }





    # Reuse Request Page
    public function requestCodeReusePage($codeType, $itemCode)
    {
        return view('eg_invoice.edit')->with([
            'itemcode' => $itemCode,
            'codetype' => $codeType,
        ]);
    }

    # Send reuse request to ETA
    public function requestCodeReuse(Request $request)
    {
        # Validate data
        $this->validate($request, [
            'codetype' => 'required',
            'itemcode' => 'required',
            'comment' => 'required',
        ]);

        # Login as a TaxPayers
        $access_token = $this->getToken();

        # Request Body
        $params =  [
            'items' => [[
                "codetype" => $request->codetype,
                "itemCode" => $request->itemcode,
                "comment"  => $request->comment
            ]]
        ];

        # Request reuse
        $getDocuments = Http::withToken($access_token)->put(
            $this->baseUrl . '/api/v1.0/codetypes/requests/codeusages',
            $params
        );

        return redirect()->back();
    }

    # Update Code Page
    public function getCodeDetailsByItemKey($codeType, $itemCode, $codeUsageRequestID)
    {
        $access_token = $this->getToken();

        $getCode = Http::withToken($access_token)->get(
            $this->baseUrl . '/api/v1.0/codetypes/' . $codeType . '/codes' . '/' . $itemCode
        );

        return view('eg_invoice.edit')->with([
            'data' => $getCode->collect(),
            'codeUsageRequestID' => $codeUsageRequestID
        ]);
    }

    # Update EGS Code Usage
    public function UpdateEGSCodeUsage(Request $request)
    {
        try {
            # Validate request

            $validator = \Validator::make(
                $request->all(),
                [
                    "itemCode" => "required",
                    "codeName" => "required",
                    "codeNameAr" => "required",
                    "activeFrom" => "required",
                    "activeTo" => "nullable|after:today",
                    "description" => "nullable",
                    "descriptionAr" => "nullable",
                    "parentCode" => "required",
                    "requestReason" => "nullable",
                    "linkedCode" => "nullable"
                    ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }


            $codeUsageRequestID = $request->codeUsageRequestId;

            $data = [
            "itemCode" => $request->itemCode,
            "codeName" => $request->codeName,
            "codeNameAr" => $request->codeNameAr,
            "activeFrom" => $request->activeFrom,
            "activeTo" => $request->activeTo,
            "description" => $request->description,
            "descriptionAr" => $request->descriptionAr,
            "parentCode" => $request->parentCode,
            "requestReason" => $request->requestReason,
            "linkedCode" =>  "EG-728466198-Yes"
        ];

           // dd($data);


            # Login as a TaxPayer
            $access_token = $this->getToken();
            $getDocuments = Http::withToken($access_token)->put(
                $this->baseUrl . '/api/v1.0/codetypes/requests/codes/' . $codeUsageRequestID,
                $data
            );

            return redirect()->back()->with('success', __('Codes successfully created.'));
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage() );        }
        return redirect()->back();
    }

    ////////////////////////////////////////////////////////////////////////////
    public function searchPublishedCodeTypes()
    {
        $access_token = $this->getToken();
        $params = [
            "codeType" => "GS1",
            "ParentLevelName" => "GPC Level 4 Code - Brick",
            "OnlyActive" => "true",
            "ActiveFrom" => "2019-01-01T00:00:00Z",
            "Ps" => 10,
            "Pn" => 1,
            "OrdDir" => "Descending",
            "CodeTypeLevelNumber" => 5
        ];

        $getDocuments = Http::withToken($access_token)->get(
            $this->baseUrl . '/api/v1.0/codetypes/' . array_shift($params) . '/codes',
            $params
        );
        return collect($getDocuments->object());
    }

    public function UpdateCode()
    {
        $access_token = $this->getToken();
        $params =  ['codeType' => 'EGS', 'itemCode' => 'EG-100000053-10015'];
        $data = [
            "codeDescriptionPrimaryLang"   =>  "Dh108108 Updated",
            "codeDescriptionSecondaryLang" => "Dh108108 Updated",
            "activeTo" => null,
            "linkedCode" => ""
        ];

        $getDocuments = Http::withToken($access_token)->put(
            $this->baseUrl . '/api/v1.0/codetypes/' . $params['codeType'] . '/codes/' . $params['itemCode'],
            $data
        );
        return collect($getDocuments->object());
    }

    ////////////////////////////////////////////////////////////////////////////
    public function addGPCToDb()
    {
        $get_gpc_json = file_get_contents(public_path('dbAssets/gpc/gpc.json'));
        $array = json_decode($get_gpc_json);
        $segments = $array->Schema;

        $delete_old = DB::table('gpc_codes')->truncate();
        foreach ($segments as $segment) {
            foreach ($segment->Childs as $family) {
                foreach ($family->Childs as $class) {
                    foreach ($class->Childs as $brick) {
                        $addBrick = DB::table('gpc_codes')->insert([
                            'code' => $brick->Code,
                            'title' => $brick->Title,
                        ]);
                    }
                }
            }
        }

        return redirect()->back();
    }
    ###################################################################################################################
    public function getCodes()
    {
        # Login as a TaxPayer
        $access_token = $this->getToken();
        $url = $this->baseUrl . '/api/v1.0/codetypes/requests/my';
        # Get Codes
        $getCodes = Http::withToken($access_token)->get($url);

        return  $getCodes->collect();
    }
}
