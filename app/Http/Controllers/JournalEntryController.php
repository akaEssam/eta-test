<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountTwo;
use App\Models\Company;
use App\Models\JournalEntry;
use App\Models\JournalEntryTwo;
use App\Models\JournalItem;
use App\Models\JournalItemTwo;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalEntryController extends Controller
{

    public function index()
    {
        if (\Auth::user()->can('manage journal entry')) {

            if (request()->query('main_type') == 2) {
                $journal = new JournalEntryTwo();
            } else {
                $journal = new JournalEntry;
            }

            if (session()->has('company_id') && session('company_id')) {
                $journal = $journal->where('company_id', session('company_id'));
            }

            if (request()->has('company_id') && request('company_id') != null) {
                $journal = $journal->where('company_id', request('company_id'));
            }


            $journalEntries = $journal->latest()->get();




            $companies = Company::get();

            return view('journalEntry.index', compact('journalEntries', 'companies'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create journal entry')) {

            if (request()->query('main_type') == 2) {
                if ((\Auth::user()->lang) == 'ar') {
                    $accounts = ChartOfAccountTwo::select(\DB::raw('CONCAT(code, " - ", name_ar) AS code_name, id'))->get()->pluck('code_name', 'id');
                } else {
                    $accounts = ChartOfAccountTwo::select(\DB::raw('CONCAT(code, " - ", name) AS code_name, id'))->get()->pluck('code_name', 'id');
                }
            } else {
                if ((\Auth::user()->lang) == 'ar') {
                    $accounts = ChartOfAccount::select(\DB::raw('CONCAT(code, " - ", name_ar) AS code_name, id'))->get()->pluck('code_name', 'id');
                } else {
                    $accounts = ChartOfAccount::select(\DB::raw('CONCAT(code, " - ", name) AS code_name, id'))->get()->pluck('code_name', 'id');
                }
            }
            $accounts->prepend('--', '');

            $journalId = $this->journalNumber();
            $branches =  BranchController::getBranchesForCategory();
            $companies = $this->formatData(Company::get());

            $dateRange = getFromToDatesJournalsLimitation();
            $dateRangeCustom = getCustomJournalSettingsDate();

            //$message =  sprintf(__('Based On Our Rule you must insert Journal date Between %s - %s'),$dateRange['from'],$dateRange['to']);
            if (request()->has('mode') && Request()->mode == "custom") {
                $key  = (empty(Request()->key)) ? 0 : Request()->key;
                $dates = getStartAndEndOfMonth($dateRangeCustom[$key]);
                $from = $dates[0];
                $to = $dates[1];
            } else {
                $from = $dateRange['from'];
                $to = $dateRange['to'];
            }

            return view('journalEntry.create', compact('accounts', 'journalId', 'branches', 'companies', 'dateRangeCustom', 'dateRange', 'from', 'to'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create invoice')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required',
                    'accounts' => 'required',
                    // 'branch_id' => 'required',
                    'company_id' => 'nullable',
                ]
            );
            if ($validator->fails()) {

                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first())->withInput();
            }

            $status = true;
            // foreach(getCustomJournalSettingsDate() as $key => $value){
            //     if(!($request->date >= $value['from'] && $request->date <= $value['to']))
            //     {
            //       $status = false;
            //     }else{
            //         $status = true;
            //         break;
            //     }
            // }

            foreach (getCustomJournalSettingsDate() as $key => $value) {

                $dates = getStartAndEndOfMonth($value);

                if (!($request->date >= $dates[0] && $request->date <= $dates[1])) {
                    $status = false;
                } else {
                    $status = true;
                    break;
                }
            }


            $dateRang = getFromToDatesJournalsLimitation();

            if (!($request->date >= $dateRang['from'] && $request->date <= $dateRang['to']) && !$status) {
                return redirect()->back()->with('error', __('Journal Date must be between [' . $dateRang['from'] . ' - ' . $dateRang['to'] . ']'));
            }

            $accounts = $request->accounts;

            $totalDebit  = 0;
            $totalCredit = 0;
            for ($i = 0; $i < count($accounts); $i++) {
                $debit       = isset($accounts[$i]['debit']) ? $accounts[$i]['debit'] : 0;
                $credit      = isset($accounts[$i]['credit']) ? $accounts[$i]['credit'] : 0;
                $totalDebit  += $debit;
                $totalCredit += $credit;
            }

            if ($totalCredit != $totalDebit) {
                return redirect()->back()->with('error', __('Debit and Credit must be Equal.'))->withInput();
            }

            if (request()->input('main_type') == 2) {
                $journal              = new JournalEntryTwo();
            } else {
                $journal              = new JournalEntry();
            }

            $journal->journal_id  = $this->journalNumber();
            $journal->date        = $request->date;
            $journal->reference   = $request->reference;
            $journal->description = $request->description;
            $journal->branch_id   = $request->branch_id;
            $journal->company_id  = '';
            $journal->created_by  = \Auth::user()->creatorId();
            $journal->journal_type = 1;
            $journal->save();


            for ($i = 0; $i < count($accounts); $i++) {
                if (request()->input('main_type') == 2) {
                    $journalItem              = new JournalItemTwo();
                } else {
                    $journalItem              = new JournalItem();
                }

                $journalItem->journal     = $journal->id;
                $journalItem->account     = $accounts[$i]['account'];
                $journalItem->description = $accounts[$i]['description'];
                $journalItem->debit       = isset($accounts[$i]['debit']) ? $accounts[$i]['debit'] : 0;
                $journalItem->credit      = isset($accounts[$i]['credit']) ? $accounts[$i]['credit'] : 0;
                $journalItem->save();
            }

            return redirect()->route('journal-entry.index', ['main_type' => $request->input('main_type', 1)])->with('success', __('Journal entry successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function show($journalEntry)
    {
        if (\Auth::user()->can('show journal entry')) {
            // if($journalEntry->created_by == \Auth::user()->creatorId())
            // {

            if (request()->query('main_type') == 2) {
                $journalEntry = JournalEntryTwo::find($journalEntry);
            } else {
                $journalEntry = JournalEntry::find($journalEntry);
            }

            $accounts = $journalEntry->accounts;
            $settings = Utility::settings();

            $logo = asset(Storage::url('uploads/logo/'));
            $company_logo = Utility::getValByName('company_logo_dark');
            $bill_logo = Utility::getValByName('bill_logo');
            if (isset($bill_logo) && !empty($bill_logo)) {
                $img = Utility::get_file('bill_logo/') . $bill_logo;
            } else {
                $img = asset(
                    $logo .
                        '/' .
                        (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png'),
                );
            }

            return view('journalEntry.view', compact('journalEntry', 'accounts', 'settings', 'img'));
            // }
            // else
            // {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function edit($journalEntry)
    {
        if (\Auth::user()->can('edit journal entry')) {

            if (request()->query('main_type') == 2) {
                if ((\Auth::user()->lang) == 'ar') {
                    $accounts = ChartOfAccountTwo::select(\DB::raw('CONCAT(code, " - ", name_ar) AS code_name, id'))->get()->pluck('code_name', 'id');
                } else {
                    $accounts = ChartOfAccountTwo::select(\DB::raw('CONCAT(code, " - ", name) AS code_name, id'))->get()->pluck('code_name', 'id');
                }
            } else {
                if ((\Auth::user()->lang) == 'ar') {
                    $accounts = ChartOfAccount::select(\DB::raw('CONCAT(code, " - ", name_ar) AS code_name, id'))->get()->pluck('code_name', 'id');
                } else {
                    $accounts = ChartOfAccount::select(\DB::raw('CONCAT(code, " - ", name) AS code_name, id'))->get()->pluck('code_name', 'id');
                }
            }

            if (request()->query('main_type') == 2) {
                $journalEntry = JournalEntryTwo::find($journalEntry);
            } else {
                $journalEntry = JournalEntry::find($journalEntry);
            }
            $accounts->prepend('--', '');
            $branches =  BranchController::getBranchesForCategory();
            $companies = $this->formatData(Company::get());

            return view('journalEntry.edit', compact('accounts', 'journalEntry', 'branches', 'companies'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }


    public function update(Request $request, $journalEntry)
    {
        if (\Auth::user()->can('edit journal entry')) {
            // if($journalEntry->created_by == \Auth::user()->creatorId())
            // {
            $validator = \Validator::make(
                $request->all(),
                [
                    'date' => 'required',
                    'accounts' => 'required',
                    // 'branch_id' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            if (request()->input('main_type') == 2) {
                $journalEntry = JournalEntryTwo::find($journalEntry);
            } else {
                $journalEntry = JournalEntry::find($journalEntry);
            }

            $accounts = $request->accounts;

            $totalDebit  = 0;
            $totalCredit = 0;
            for ($i = 0; $i < count($accounts); $i++) {
                $debit       = isset($accounts[$i]['debit']) ? $accounts[$i]['debit'] : 0;
                $credit      = isset($accounts[$i]['credit']) ? $accounts[$i]['credit'] : 0;
                $totalDebit  += $debit;
                $totalCredit += $credit;
            }

            if ($totalCredit != $totalDebit) {
                return redirect()->back()->with('error', __('Debit and Credit must be Equal.'));
            }

            $journalEntry->date        = $request->date;
            $journalEntry->reference   = $request->reference;
            $journalEntry->description = $request->description;
            $journalEntry->branch_id = $request->branch_id;
            $journalEntry->created_by  = \Auth::user()->creatorId();
            $journalEntry->save();

            for ($i = 0; $i < count($accounts); $i++) {
                if (request()->input('main_type') == 2) {
                    $journalItem = JournalItemTwo::find($accounts[$i]['id']);

                    if ($journalItem == null) {
                        $journalItem          = new JournalItemTwo();
                        $journalItem->journal = $journalEntry->id;
                    }
                } else {
                    $journalItem = JournalItem::find($accounts[$i]['id']);

                    if ($journalItem == null) {
                        $journalItem          = new JournalItem();
                        $journalItem->journal = $journalEntry->id;
                    }
                }

                if (isset($accounts[$i]['account'])) {
                    $journalItem->account = $accounts[$i]['account'];
                }

                $journalItem->description = $accounts[$i]['description'];
                $journalItem->debit  = isset($accounts[$i]['debit']) ? $accounts[$i]['debit'] : 0;
                $journalItem->credit = isset($accounts[$i]['credit']) ? $accounts[$i]['credit'] : 0;
                $journalItem->save();
            }

            return redirect()->route('journal-entry.index', ['main_type' => request()->input('main_type', 1)])->with('success', __('Journal entry successfully updated.'));
            // }
            // else
            // {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($journalEntry)
    {

        if (\Auth::user()->can('delete journal entry')) {
            // if($journalEntry->created_by == \Auth::user()->creatorId())
            // {

            if (request()->query('main_type') == 2) {
                $journalEntry = JournalEntryTwo::find($journalEntry);
                $journalEntry->delete();

                JournalItemTwo::where('journal', '=', $journalEntry->id)->delete();
            } else {
                $journalEntry = JournalEntry::find($journalEntry);
                $journalEntry->delete();

                JournalItem::where('journal', '=', $journalEntry->id)->delete();
            }



            return redirect()->route('journal-entry.index', ['main_type' => request()->query('main_type', 1)])->with('success', __('Journal entry successfully deleted.'));
            // }
            // else
            // {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    function journalNumber()
    {
        if (request()->input('main_type') == 2) {
            $latest = JournalEntryTwo::latest('journal_id')->first();
        } else {
            $latest = JournalEntry::latest('journal_id')->first();
        }

        if (!$latest) {
            return 1;
        }

        return $latest->journal_id + 1;
    }

    public function accountDestroy(Request $request)
    {

        if (\Auth::user()->can('delete journal entry')) {
            if (request()->query('main_type') == 2 || request()->input('main_type') == 2) {
                JournalItemTwo::where('id', '=', $request->id)->delete();
            } else {
                JournalItem::where('id', '=', $request->id)->delete();
            }

            return redirect()->back()->with('success', __('Journal entry account successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function changeStatus($id)
    {
        if (\Auth::user()->can('edit journal entry')) {
            if (request()->query('main_type') == 2) {
                $journal = JournalEntryTwo::find($id);
            } else {
                $journal = JournalEntry::find($id);
            }

            if ($journal) {
                $status = ($journal->status == 0) ? 1 : 0;
                $journal->update(['status' =>  $status]);
            }

            return redirect()->back()->with('success', __('Journal entry status successfully change.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function confirm($id)
    {
        if (\Auth::user()->can('edit journal entry')) {
            if (request()->query('main_type') == 2) {
                $journal = JournalEntryTwo::find($id);
            } else {
                $journal = JournalEntry::find($id);
            }

            if ($journal) {
                $status = 2;
                $journal->update(['status' =>  $status]);
            }

            return redirect()->back()->with('success', __('Journal entry status successfully change.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function print($id)
    {
        if (request()->query('main_type') == 2) {
            $journalEntry = JournalEntryTwo::find($id);
        } else {
            $journalEntry = JournalEntry::find($id);
        }

        $accounts = $journalEntry->accounts;
        $settings = Utility::settings();

        $logo = asset(Storage::url('uploads/logo/'));
        $company_logo = Utility::getValByName('company_logo_dark');
        $bill_logo = Utility::getValByName('bill_logo');
        if (isset($bill_logo) && !empty($bill_logo)) {
            $img = Utility::get_file('bill_logo/') . $bill_logo;
        } else {
            $img = asset(
                $logo .
                    '/' .
                    (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png'),
            );
        }

        return view('journalEntry.print', compact('journalEntry', 'accounts', 'settings', 'img'));
    }

    private static function formatData($data)
    {
        $temp = [];
        foreach ($data as $key => $value) {
            $temp[$value->id] = $value->name_en;
        }
        return $temp;
    }
}
