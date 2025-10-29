<?php

namespace App\Exports;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountSubType;
use App\Models\ChartOfAccountType;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BalanceSheetExport implements FromView
{

    public function view(): View
    {
        $category = 1;
        // if (!empty($request->start_date) && !empty($request->end_date)) {
        //     $start = $request->start_date;
        //     $end   = $request->end_date;
        // } else {
        $start = date('Y-m-01');
        $end   = date('Y-m-t');
        // }

        $types    = ChartOfAccountType::where('category', $category)->get();
        $chartAccounts = [];
        foreach ($types as $type) {
            $subTypes     = ChartOfAccountSubType::where('type', $type->id)->get();
            $subTypeArray = [];
            foreach ($subTypes as $subType) {
                $accounts     = ChartOfAccount::where('type', $type->id)->where('sub_type', $subType->id)->get()->map(function ($item) {
                    if ((\Auth::user()->lang) == 'ar') {
                        $item['name'] = $item['name_ar'];
                    }
                    return $item;
                });
                $accountArray = [];
                foreach ($accounts as $account) {


                    $journalItem = JournalItem::select(\DB::raw('sum(credit) as totalCredit'), \DB::raw('sum(debit) as totalDebit'), \DB::raw('sum(credit) - sum(debit) as netAmount'))
                        ->where('account', $account->id);

                    $journals =  JournalEntry::where('status', 1);
                    if (applyBranch()) {
                        $journals = $journals->where('branch_id', applyBranch());
                    }

                    $journals = $journals->pluck('journal_id');
                    $journalItem->whereIn('journal', $journals);

                    $journalItem->where('created_at', '>=', $start);
                    $journalItem->where('created_at', '<=', $end);
                    $journalItem          = $journalItem->first();

                    $data['account_name'] = $account->name;
                    $data['totalCredit']  = $journalItem->totalCredit;
                    $data['totalDebit']   = $journalItem->totalDebit;
                    $data['netAmount']    = $journalItem->netAmount;
                    $accountArray[]       = $data;
                }
                $subTypeData['subType'] = $subType->name;
                $subTypeData['account'] = $accountArray;
                $subTypeArray[]         = $subTypeData;
            }

            $chartAccounts[$type->name] = $subTypeArray;
        }

        $filter['startDateRange'] = $start;
        $filter['endDateRange']   = $end;


        return view('report.balance_sheet_export', compact('filter', 'chartAccounts'));
    }
}
