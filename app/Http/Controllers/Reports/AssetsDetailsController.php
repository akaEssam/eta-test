<?php

namespace App\Http\Controllers\Reports;

use App\Exports\CustomReports\AssetExport;
use App\Exports\CustomReports\GeneralAssetExport;
use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetExtreData;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AssetsDetailsController extends Controller
{


    public function index()
    {
        if (\Auth::user()->can('manage assets')) {

            if (Request()->has('year')) {
                session()->put('assets_year', Request()->get('year'));
            }

            $assets = [];
            if (Request()->has('year') || session()->has('assets_year')) {

                $assets = Asset::with('details')->where('created_by', '=', \Auth::user()->creatorId());

                if (applyBranch()) {

                    $assets = $assets->where('branch_id', applyBranch());
                }

                $assets = $assets->get();
            }

            $years = [];
            for ($i = 2020; $i <= date('Y'); $i++) {
                $years[$i] = $i;
            }
            return view('arkanReports.assetsDetails.index', compact('assets', 'years'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }





    public function store(Request $request)
    {
        if (\Auth::user()->can('create assets')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'year' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            try {

                $op = AssetExtreData::where(['asset_id' => $request->asset_id, 'year' => $request->year]);


                if ($op->count() > 0) {
                    $data = $op->get(['remove', 'extra']);

                    $remove = (int)($request->has('remove')) ? $request->remove : $data[0]->remove;
                    $extra =  (int)($request->has('extra')) ? $request->extra : $data[0]->extra;

                    $op->update(['extra' => $extra, 'remove' => $remove, 'created_by' => \Auth::user()->creatorId()]);
                } else {
                    $op->Create(['asset_id' => $request->asset_id, 'year' => $request->year, 'extra' => $request->extra, 'remove' => $request->remove, 'created_by' => \Auth::user()->creatorId()]);
                }
                session()->put('assets_year', Request()->get('year'));

                return redirect()->route('General-Assets-Report.index')->with('success', __('Assets successfully created.'));
            } catch (Exception $exception) {

                return redirect()->back()->with('error', __('Error Occur try Again.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function export()
    {
        $name = 'General_Assets_' . date('Y-m-d i:h:s');
        $data = Excel::download(new GeneralAssetExport, $name . '.xlsx');
        ob_end_clean();
        return $data;
    }

    public function reset(){
        session()->forget('assets_year');
        return redirect()->route('General-Assets-Report.index');
    }
}
