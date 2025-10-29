<?php

namespace App\Http\Controllers\Reports;

use App\Exports\CustomReports\General_income_view;
use App\Exports\CustomReports\General_incomeExport;
use App\Exports\CustomReports\general_reportExport;
use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class IncomeMenuReportController extends Controller
{

    public function index(Request $request)
    {
        $branches = Branch::get();
        $branches = FormatData($branches);

        $years = [];
        for ($i = 2020; $i <= date('Y'); $i++) {
            $years[$i] = $i;
        }

        $data = [];
        if($request->has('year'))
        {
         $date =  $request->year;
         // Check if reuqest has branch || Not .
         $branch = ($request->has('branch')) ? $request->branch : null;

        $data = new General_income_view($date, $branch);
        $data = $data->view();
        }




        return view('arkanReports.incomeMenu.incomeMenu',['branches' => $branches , 'years' => $years , 'data' => $data ]);
    }

    public function export(Request $request)
    {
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

        $date =  $request->year;
        $name = 'قائمة الدخل' . date('Y-m-d i:h:s');

        // Check if reuqest has branch || Not .
        $branch = ($request->has('branch')) ? $request->branch : null;

        $data = Excel::download(new General_incomeExport($date, $branch), $name . '.xlsx');
        ob_end_clean();
        return $data;
    }


}
