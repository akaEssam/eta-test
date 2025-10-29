<?php

namespace App\Exports;

use App\Models\JournalItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TrialBalanceExport implements FromView
{

    public function view(): View
    {
        $years = [];
        for ($i = 2020; $i <= date('Y'); $i++) {
            $years[$i] = $i;
        }

        // if (!empty($request->year)) {
        //     $date = getYearStartAndEndDates($request->year);
        //     $year = $request->year;
        // } else {
        $date = getYearStartAndEndDates(date('Y'));
        $year = date('Y');
        // }

        $start = $date['start'];
        $end = $date['end'];

        $journalItem = JournalItem::select('chart_of_accounts.code', 'chart_of_accounts.id', 'chart_of_accounts.name', \DB::raw('sum(credit) as totalCredit'), \DB::raw('sum(debit) as totalDebit'), \DB::raw('sum(credit) - sum(debit) as netAmount'));
        $journalItem->leftjoin('journal_entries', 'journal_entries.id', 'journal_items.journal');
        $journalItem->leftjoin('chart_of_accounts', 'journal_items.account', 'chart_of_accounts.id');
        $journalItem->whereIn('chart_of_accounts.type', [1, 2, 5, 6]);
        $journalItem->where('journal_items.created_at', '>=', $start);
        $journalItem->where('journal_items.created_at', '<=', $end);

        if (applyBranch()) {
            $journalItems = $journalItem->where('journal_entries.branch_id', applyBranch());
        }

        $journalItems = $journalItem->where('journal_entries.status', 1);

        $journalItem->groupBy('account');
        $journalItem = $journalItem->get()->toArray();



        $filter['startDateRange'] = $start;
        $filter['endDateRange']   = $end;

        return view('report.trial_balance_export', compact('filter', 'journalItem', 'years', 'year'));
    }
}
