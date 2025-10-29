<?php

namespace App\Exports\CustomReports;

use App\Models\Asset;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class GeneralAssetExport implements FromView
{
    public function view(): View
    {
        $assets = Asset::with('details');

        if (applyBranch()) {

            $assets = $assets->where('branch_id', applyBranch());
        }

        $assets =  $assets->get();

        return view('arkanReports.assetsDetails.reportExport', ['assets' => $assets]);
    }
}
