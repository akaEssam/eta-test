<?php

namespace App\Exports\CustomReports;

use App\Models\Asset;
use App\Models\BankAccount;
use App\Models\CustomerPapers;
use App\Models\SuppliersPapers;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class general_reportExport  implements FromView
{
    public function view(): View
    {

        $Assets = Asset::get(['id', 'name', 'purchase_date', 'amount', 'percentage', 'description'])->map(function ($item){
            $date1 = Carbon::parse($item->purchase_date);
            $date2 = Carbon::parse(date('Y'));
            $differenceInYears = $date2->diffInYears($date1);
            $item->total_number = $differenceInYears * $item->amount * ($item->percentage / 100);
            $item->total = \Auth::user()->priceFormat( $item->total_number);

            $item->percentage = $item->percentage . '%';
            return $item;
        });
        $assetsTotal = $Assets->sum('total_number');

        $CustomerPapers = CustomerPapers::get(['id', 'name', 'amount', 'description', 'created_at'])->map(function ($item) {
            $item->amount_number = $item->amount;
            $item->amount = \Auth::user()->priceFormat($item->amount);
            return $item;
        });

        $customerPapersTotal = $CustomerPapers->sum('amount_number');

        $SuppliersPapers = SuppliersPapers::get(['id', 'name', 'amount', 'description', 'created_at'])->map(function ($item) {

            $item->amount_number = $item->amount;
            $item->amount = \Auth::user()->priceFormat($item->amount);
            return $item;
        });

        $suppliersPapersTotal = $SuppliersPapers->sum('amount_number');

        $bankAccounts = BankAccount::get();
        $bankAccountsTotal = $bankAccounts->sum('opening_balance');

        return view('arkanReports.generalReport', [
            'Assets' =>  $Assets,
            'SuppliersPapers' => $SuppliersPapers ,
            'CustomerPapers'  => $CustomerPapers,
            'bankAccounts'  => $bankAccounts,
            'totals' => [$assetsTotal ,$suppliersPapersTotal ,$customerPapersTotal ,$bankAccountsTotal]
        ]);
    }
}
