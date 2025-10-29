<?php

namespace App\Exports;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountSubType;
use App\Models\ChartOfAccountType;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class JournalSheetExport implements FromView
{

    public function view(): View
    {

        $journal = new JournalEntry();
        if (applyBranch()) {
            $journalEntries = $journal->where('branch_id', applyBranch())->get();
        }else{
            $journalEntries = $journal->get();

        }

        return view('report.journal_sheet_export', compact('journalEntries'));
    }
}
