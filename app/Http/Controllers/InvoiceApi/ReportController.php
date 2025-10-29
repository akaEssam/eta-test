<?php

namespace App\Http\Controllers\InvoiceApi;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use App\Models\InvoiceApi;
use App\Models\InvoiceProduct;
use App\Models\PackageApi;
use App\Models\PlansApi;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    // Users Report .
    public function getUserReport(Request $request)
    {
        $condition = [];
        if ($request->has('dateFrom')) {
            $condition[] = ['bill_created', '>=', $request->dateFrom];
        }

        if ($request->has('dateTo')) {
            $condition[] = ['bill_created', '<=', $request->dateTo];
        }

        $data =  InvoiceApi::groupBy('bill_clientid')
            ->where($condition)
            ->selectRaw('sum(bill_final_amount) as sum, bill_clientid')
            ->simplePaginate(20);

        return view('invoiceApi.reports.customers.index', ['data' => $data]);
    }

    public function getSingleUserReport($id)
    {
        $data =  InvoiceApi::with(['leadPlan', 'leadCategory'])->where('bill_clientid', $id)->get();
        return view('invoiceApi.reports.customers.details', ['data' => $data]);
    }


    // Package Report .
    public function getPackageReport(Request $request)
    {
        $condition = [];
        if ($request->has('dateFrom')) {
            $condition[] = ['bill_created', '>=', $request->dateFrom];
        }

        if ($request->has('dateTo')) {
            $condition[] = ['bill_created', '<=', $request->dateTo];
        }

         $data = PackageApi::get();

         $temp = [];
         foreach ($data as $key => $value) {

            $plans_id = PlansApi::where('package_id',$value->id)->pluck('id')->toArray();

            $invoices =  InvoiceApi::
                 whereIn('plan_id', $plans_id)
                 ->where($condition)
                 ->get()
                ->sum('bill_final_amount');

                $temp[] = [ 'id' => $value->id ,'name' => $value->name , 'sum' => $invoices];
         }

        return view('invoiceApi.reports.packages.index', ['data' => $temp]);
    }

    public function getSinglePackageReport($id)
    {

        $plans_id = PlansApi::where('package_id',$id)->pluck('id')->toArray();

        $data =  InvoiceApi::with(['leadPlan', 'leadCategory'])
            ->whereIn('plan_id', $plans_id)
            ->simplePaginate(20);
        return view('invoiceApi.reports.packages.details', ['data' => $data]);
    }


   // Creator .
   public function getCreatorReport(Request $request)
   {
       $condition = [];
       if ($request->has('dateFrom')) {
           $condition[] = ['bill_created', '>=', $request->dateFrom];
       }

       if ($request->has('dateTo')) {
           $condition[] = ['bill_created', '<=', $request->dateTo];
       }

       $data =  InvoiceApi::groupBy('bill_creatorid')
           ->where($condition)
           ->selectRaw('sum(bill_final_amount) as sum, bill_creatorid')
           ->simplePaginate(20);

       return view('invoiceApi.reports.creators.index', ['data' => $data]);
   }

   public function getSingleCreatorReport($id)
   {
       $data =  InvoiceApi::with(['leadPlan', 'leadCategory'])->where('bill_creatorid', $id)->simplePaginate(20);
       return view('invoiceApi.reports.creators.details', ['data' => $data]);
   }



    // Plan Report .
    public function getPlanReport(Request $request)
    {
        $condition = [];
        if ($request->has('dateFrom')) {
            $condition[] = ['bill_created', '>=', $request->dateFrom];
        }

        if ($request->has('dateTo')) {
            $condition[] = ['bill_created', '<=', $request->dateTo];
        }

        $data =  InvoiceApi::with('leadPlan')
            ->groupBy('plan_id')
            ->where($condition)
           ->selectRaw('sum(bill_final_amount) as sum, plan_id')
            ->simplePaginate(20);

        return view('invoiceApi.reports.plans.index', ['data' => $data]);
    }

    public function getSinglePlanReport($id)
    {
        $data =  InvoiceApi::with(['leadPlan', 'leadCategory'])
          ->where('plan_id', $id)
         ->simplePaginate(20);
        return view('invoiceApi.reports.plans.details', ['data' => $data]);
    }


}
