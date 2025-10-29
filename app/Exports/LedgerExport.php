<?php

namespace App\Exports;

use App\Models\ChartOfAccount;
use App\Models\JournalItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LedgerExport implements FromView
{
    public function view(): View
    {
        $accounts = ChartOfAccount::get()->pluck('name', 'id');
        $accounts->prepend(__('Select Account'), '');


        // if (!empty($request->start_date) && !empty($request->end_date)) {
        //     $start = $request->start_date;
        //     $end   = $request->end_date;
        // } else {
        $start = date('Y-m-01');
        $end   = date('Y-m-t');
        // }

        // if (!empty($request->account)) {
        //     $account = ChartOfAccount::find($request->account);
        // } else {
        $account = ChartOfAccount::first();
        // }


        $journalItems = JournalItem::select('journal_entries.journal_id', 'journal_entries.date as transaction_date', 'journal_items.*')
            ->leftjoin('journal_entries', 'journal_entries.id', 'journal_items.journal')
            ->where('account', !empty($account) ? $account->id : 0);

        if (applyBranch()) {
            $journalItems = $journalItems->where('journal_entries.branch_id', applyBranch());
        }

        $journalItems = $journalItems->where('journal_entries.status', 1);

        $journalItems->where('date', '>=', $start);
        $journalItems->where('date', '<=', $end);
        $journalItems = $journalItems->get();

        $balance = 0;
        $debit   = 0;
        $credit  = 0;
        foreach ($journalItems as $item) {
            if ($item->debit > 0) {
                $debit += $item->debit;
            } else {
                $credit += $item->credit;
            }

            $balance = $credit - $debit;
        }

        $filter['balance']        = $balance;
        $filter['credit']         = $credit;
        $filter['debit']          = $debit;
        $filter['startDateRange'] = $start;
        $filter['endDateRange']   = $end;


        return view('report.export_ledger', compact('filter', 'journalItems', 'account', 'accounts'));
    }
}
