<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class ChartOfAccountExport implements FromView
{
    public function view(): View
    {
        $data = getChartsOfAccountType();
        return view('chartOfAccount.export')->with([
            'data' => $data
        ]);
    }
}
