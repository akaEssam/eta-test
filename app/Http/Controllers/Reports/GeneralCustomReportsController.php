<?php

namespace App\Http\Controllers\Reports;

use App\Exports\CustomReports\general_reportExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class GeneralCustomReportsController extends Controller
{

    public function export()
    {
        $name = 'الميزانية' . date('Y-m-d i:h:s');
        $data = Excel::download(new general_reportExport, $name . '.xlsx');
        ob_end_clean();
        return $data;
    }

}
