<?php

namespace App\Exports\CustomReports;

use App\Models\Asset;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssetExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = Asset::get(['id', 'name', 'purchase_date', 'amount', 'percentage', 'description'])->map(function ($item) {
            $date1 = Carbon::parse($item->purchase_date);
            $date2 = Carbon::parse(date('Y'));
            $differenceInYears = $date2->diffInYears($date1);
            $item->total = \Auth::user()->priceFormat($differenceInYears * $item->amount * ($item->percentage / 100));
            $item->percentage = $item->percentage . '%';
            return $item;
        });

        return $data;
    }

    public function headings(): array
    {
        return [
            "Reference Number",
            "Title",
            "Purchase Date",
            "Price",
            "Percentage",
            "description",
            "Total depreciation"
        ];
    }
}
