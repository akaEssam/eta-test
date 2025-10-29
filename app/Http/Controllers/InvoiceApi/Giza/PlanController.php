<?php

namespace App\Http\Controllers\InvoiceApi\Giza;

use App\Http\Controllers\Controller;
use App\Http\Controllers\InvoiceApi\Giza\PackageController;
use App\Models\PlansApi;
use App\Models\PlansApi_newGiza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class PlanController extends Controller
{
    //
    public function fetchPlanData()
    {
        set_time_limit(300000);
        $response = Http::asForm()->get('https://arkan.lemonzestapps.com/api/get-plans')->collect();

        foreach ($response['content'] as $key => $value) {
            PlansApi::create($value);
        }
    }

    public function index()
    {
        $data =  PlansApi_newGiza::orderBy('id', 'desc')->simplePaginate(20);
        return view('invoiceApi.Giza.plans.index', ['data' => $data]);
    }

    public function create()
    {
        $packages = app(PackageController::class)->getPackages();
        return view('invoiceApi.Giza.plans.add', ['packages' => $packages]);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            "name" => "required",
            "package_id" => "required",
            "price" => "required",
            'duration_type' => 'required',
            'duration' => 'required'
        ]);
        $op = PlansApi_newGiza::create($data);
        if ($op) {
            return redirect()->back()->with('success', __('Plan successfully added.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function edit($id)
    {
        $data = PlansApi_newGiza::find($id);
        $packages = app(PackageController::class)->getPackages();
        return view('invoiceApi.Giza.plans.edit', ['data' => $data, 'packages' => $packages]);
    }

    public function update(Request $request, $id)
    {
        $data =  $this->validate($request, [
            "name" => "required",
            "package_id" => "required",
            "price" => "required",
            'duration_type' => 'required',
            'duration' => 'required'
        ]);
        $op = PlansApi_newGiza::find($id)->update($data);
        if ($op) {
            return redirect()->back()->with('success', __('Plan successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function destroy($id)
    {
        $op = PlansApi_newGiza::find($id)->delete();

        if ($op) {
            return redirect()->back()->with('success', __('Plan successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function getPlans()
    {
        $data = PlansApi_newGiza::get();
        $result = $this->formateData($data);
        return $result;
    }

    private function formateData($data)
    {
        $temp = [];
        foreach ($data as $value) {
            $temp[$value->id] = $value->name;
        }
        return $temp;
    }
}
