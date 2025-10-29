<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
 use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ajaxCallsController extends Controller
{
    # Get Clients by their types
    public function getTypeClients(Request $request)
    {
        $customers = DB::table('e_invoice_customers')->where('client_type', $request->client_type)->get();

        if (count($customers) > 0) {
            $html = '';

            foreach ($customers as $customer) {
                $html .= '<option value="' . $customer->id . '">' . $customer->receiver_name . '</optoin>';
            }
        } else {
            $html = '{{ __("admin.nodata") }}';
        }

        return response()->json([
            'data' => $html,
        ]);
    }

    # Get Client Data
    public function getClientData(Request $request)
    {
        $customer = DB::table('e_invoice_customers')->find($request->client_id);
        return response()->json(['data' => $customer]);
    }

    # Get Client Data By Id
    public function getClientDataById(Request $request)
    {
        $data = customer::where([
            'client_type' => $request->client_type
        ]);

        if ($request->client_type == 'B') {
            $data = $data->where('commercial_register', 'LIKE', '%' . $request->id . '%');
        } else {
            $data = $data->where('identity_id', 'LIKE', '%' . $request->id . '%');
        }

        $data = $data->get();

        return response()->json(['data' => $data]);
    }



       # Get Sub Taxes
       public function getSubTaxes(Request $request)
       {
           $main_tax = $request->main_tax_id;

           $subTax = DB::table('subcategories')->where('category_id', $main_tax)->get();

           $data = '<label class="col-form-label col-md-3 col-sm-3 label-align">SubTax<span
           class="required">*</span></label>
               <div class="col-md-6 col-sm-6"><select name="sub_taxes[]" class="form-control subtasksoptions">';

           if (count($subTax) > 0) {
               $data .= '<option value="none">Choose Option</option>';
               foreach ($subTax as $tax) {
                   $data .= '<option value="' . $tax->id . '">' . $tax->title_en . '</option>';
               }
           } else {
               $data .= '<option disabled>noOptionsAvailable</option>';
           }

           $data .= '</select></div>';

           return response()->json(['data' => $data], 200);
       }


}
