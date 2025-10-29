<?php

namespace App\Exports\CustomReports;

use App\Models\Asset;
use App\Models\BankAccount;
use App\Models\CustomerPapers;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\InvoiceApi;
use App\Models\InvoiceApi_downTown;
use App\Models\InvoiceApi_newGiza;
use App\Models\PaySlip;
use App\Models\SuppliersPapers;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class General_incomeExport  implements FromView
{

    private $year;
    private $branch;
    private $is_excel;
    public function __construct($year, $branch , $is_excel = true)
    {
        $this->year = $year;
        $this->branch = $branch;
        $this->is_excel = $is_excel;
    }

    public function view(): View
    {
        $Assets = Asset::get(['purchase_date', 'amount', 'percentage', 'description'])->map(function ($item) {
            $date1 = Carbon::parse($item->purchase_date);
            $date2 = Carbon::parse($this->year);
            $item->total = ($this->year >= $date1->format('Y')) ? 1 * $item->amount * ($item->percentage / 100) : 0;

            return $item;
        });
        $assetsTotal = $Assets->sum('total');


        $startOfYear = Carbon::createFromDate($this->year, 1, 1)->format('Y-m-d');
        $endOfYear   = Carbon::createFromDate($this->year)->endOfYear()->format('Y-m-d');


        // Get Expenses (Employees Salary ) . . .
        if (is_null($this->branch)) {
            $paysilp    = PaySlip::whereBetween('salary_month', [$startOfYear, $endOfYear])->sum('final_pay');
        } else {
            $employees = Employee::where('branch_id', $this->branch)->pluck('employee_id')->toArray();
            $paysilp   = PaySlip::whereIn('employee_id', $employees)->whereBetween('salary_month', [$startOfYear, $endOfYear])->sum('final_pay');
        }

        $invoiceArkanIncomeSubTotal = null;
        $invoiceNewGizaIncomeSubTotal = null;
        $invoiceDownTownIncomeSubTotal = null;

        // switch ($this->branch) {
        //     case 1:
        //         $invoiceArkanIncomeSubTotal = InvoiceApi::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceArkanIncomeSubTotal = array_sum($invoiceArkanIncomeSubTotal);
        //         break;

        //     case 2:
        //         $invoiceNewGizaIncomeSubTotal  = InvoiceApi_newGiza::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceNewGizaIncomeSubTotal = array_sum($invoiceNewGizaIncomeSubTotal);
        //         break;

        //     case 3:
        //         $invoiceDownTownIncomeSubTotal = InvoiceApi_downTown::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceDownTownIncomeSubTotal = array_sum($invoiceDownTownIncomeSubTotal);
        //         break;

        //     default:

        //         $invoiceArkanIncomeSubTotal = InvoiceApi::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceArkanIncomeSubTotal = array_sum($invoiceArkanIncomeSubTotal);


        //         $invoiceNewGizaIncomeSubTotal  = InvoiceApi_newGiza::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceNewGizaIncomeSubTotal = array_sum($invoiceNewGizaIncomeSubTotal);

        //         $invoiceDownTownIncomeSubTotal = InvoiceApi_downTown::whereBetween('bill_created', [$startOfYear, $endOfYear])->get()->map(function ($item) {

        //             if ($item->partial_included == 1) {
        //                 $item->bill_subtotal = $item->bill_subtotal - ($item->bill_subtotal * ($item->included_value / 100));
        //             }
        //             return $item->bill_subtotal;
        //         })->toArray();
        //         $invoiceDownTownIncomeSubTotal = array_sum($invoiceDownTownIncomeSubTotal);
        // }

        // $systemInvoices = Invoice::whereBetween('issue_date', [$startOfYear, $endOfYear])->get()->map(function ($item) {
        //     $bill_subtotal = $item->getDue();
        //     if ($item->partial_included == 1) {
        //         $item->bill_subtotal = $bill_subtotal - ($bill_subtotal * ($item->included_value / 100));
        //     }
        //     return $item->bill_subtotal = $bill_subtotal;
        // })->toArray();

        // $systemInvoices = array_sum($systemInvoices);

        $systemInvoices = new Invoice;

        if (!is_null($this->branch)) {
            $systemInvoices = $systemInvoices::where('branch_id',$this->branch);
        }
        $systemInvoices = Invoice::whereBetween('issue_date', [$startOfYear, $endOfYear])->get()->map(function ($item) {
            $bill_subtotal = $item->getPaidInvoice();
            if ($item->partial_included == 1) {
                $item->bill_subtotal = $bill_subtotal - ($bill_subtotal * ($item->included_value / 100));
            }
            return $item->bill_subtotal = $bill_subtotal;
        })->toArray();


        if($this->is_excel){
        return view('arkanReports.incomeMenu.generalReport', [
            'assetsTotal' => \Auth::user()->priceFormat($assetsTotal),
            // 'arkanTotalincome' => $invoiceArkanIncomeSubTotal,
            // 'newGizaIncome'  => $invoiceNewGizaIncomeSubTotal,
            // 'downTownIncome' => $invoiceDownTownIncomeSubTotal,
            'expenses' => \Auth::user()->priceFormat($paysilp),
            'date' => $endOfYear,
            'systemInvoices' => $systemInvoices
        ]);
    }else{
        [
            'assetsTotal' => \Auth::user()->priceFormat($assetsTotal),
            'arkanTotalincome' => $invoiceArkanIncomeSubTotal,
            'newGizaIncome'  => $invoiceNewGizaIncomeSubTotal,
            'downTownIncome' => $invoiceDownTownIncomeSubTotal,
            'expenses' => \Auth::user()->priceFormat($paysilp),
            'date' => $endOfYear,
            'systemInvoices' => $systemInvoices
        ];
    }
    }
}
