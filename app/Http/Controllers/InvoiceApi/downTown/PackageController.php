<?php

namespace App\Http\Controllers\InvoiceApi\downTown;

use App\Http\Controllers\Controller;
use App\Models\PackageApi_downTown;
use App\Models\PackageApi_newGiza;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    //
    public function fetchPackageData()
    {
        set_time_limit(300000);
        $response = Http::asForm()->get('https://arkan.lemonzestapps.com/api/get-packages')->collect();

        foreach ($response['content'] as $key => $value) {

            PackageApi_newGiza::create($value);
        }
    }

    public function index()
    {
        $data =  PackageApi_downTown::orderBy('id','desc')->simplePaginate(20);
        return view('invoiceApi.DownTown.packages.index', ['data' => $data]);
    }


    public function create()
    {
        return view('invoiceApi.DownTown.packages.add');
    }

    public function store(Request $request)
    {
        $data =  $this->validate($request, [
            "name" => "required",
            "active" => "required",
            "type" => "required"
        ]);
        $op = PackageApi_downTown::create($data);
        if ($op) {
            return redirect()->back()->with('success', __('Package successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function edit($id)
    {
        $data = PackageApi_downTown::find($id);
        return view('invoiceApi.DownTown.packages.edit', ['data' => $data]);
    }

    public function update(Request $request, $id)
    {

        $data =  $this->validate($request, [
            "name" => "required",
            "active" => "required",
            "type" => "required"
        ]);
        $op = PackageApi_downTown::find($id)->update($data);
        if ($op) {
            return redirect()->back()->with('success', __('Package successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function destroy($id)
    {
        $op = PackageApi_downTown::find($id)->delete();

        if ($op) {
            return redirect()->back()->with('success', __('Package successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Try Again.'));
        }
    }

    public function getPackages(){
        $data = PackageApi_downTown::get();
        $result = $this->formateData($data);
        return $result;
    }

    private function formateData($data){
        $temp = [];
        foreach ($data as $value) {
           $temp[$value->id] = $value->name;
        }
        return $temp;
    }
}
