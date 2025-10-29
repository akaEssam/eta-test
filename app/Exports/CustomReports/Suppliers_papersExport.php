<?php

namespace App\Exports\CustomReports;

use App\Models\Asset;
use App\Models\CustomerPapers;
use App\Models\SuppliersPapers;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Suppliers_papersExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {


        $model = new SuppliersPapers;
        if (applyBranch()) {

            $model = $model->where('branch_id', applyBranch());
        }

        $data = $model->get(['id', 'name', 'amount', 'description', 'created_at'])->map(function ($item) {

            $item->amount = \Auth::user()->priceFormat($item->amount);
            return $item;
        });



        return $data;
    }

    public function headings(): array
    {
        return [
            "Reference Number",
            "Title",
            "Price",
            "description",
            "Created At"
        ];
    }
}
