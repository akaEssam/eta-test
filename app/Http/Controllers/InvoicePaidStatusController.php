<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceApi;
use App\Models\InvoiceApi_downTown;
use App\Models\InvoiceApi_newGiza;
use Exception;
use Illuminate\Http\Request;


class InvoicePaidStatusController extends Controller
{

    public function view(Request $request, $id, $module)
    {
        if (\Auth::user()->can('edit invoice') || true) {

            $folder = $this->Mapper($module)[0];

            return view($folder . '.paidStatus', ['module' => $module, 'id' => $id]);
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /*
      * @TODO will be refactored
    */
    private function Mapper($module)
    {
        $data = [];
        switch ($module) {
            case 'invoice':
                $data = ['invoice', resolve(Invoice::class)];
                break;

            case 'arkan':
                $data = ['invoice', resolve(InvoiceApi::class)];
                break;

            case 'giza':
                $data = ['invoice', resolve(InvoiceApi_newGiza::class)];
                break;

            case 'down-town':
                $data = ['invoice', resolve(InvoiceApi_downTown::class)];
                break;
        }
        return $data;
    }

    public function makePartiallyIncluded(Request $request)
    {

        try {
            $model =  $this->Mapper($request->module)[1];
            $op = $model::find($request->id)->update(['partial_included' => 1, 'included_value' => $request->percentage]);

            if ($op) {
                return redirect()->back()->with('success', __('Status successfully changed.'));
            } else {
                return response()->json(['error' => __('Errory Try Again.')], 500);
            }
        } catch (Exception $except) {
            return response()->json(['error' => __('Errory Try Again.')], 500);
        }
    }

    public function makeFullyIncluded($id, $module)
    {
        try {
            $model =  $this->Mapper($module)[1];
            $op = $model::find($id)->update(['partial_included' => 0, 'included_value' => 0]);

            if ($op) {
                return redirect()->back()->with('success', __('Status successfully changed.'));
            } else {
                return response()->json(['error' => __('Errory Try Again.')], 500);
            }
        } catch (Exception $except) {
            return response()->json(['error' => __('Errory Try Again.')], 500);
        }
    }
}
