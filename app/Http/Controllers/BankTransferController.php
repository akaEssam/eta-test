<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankAccountTwo;
use App\Models\BankTransfer;
use App\Models\BankTransferTwo;
use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\Utility;
use Exception;
use Illuminate\Http\Request;

class BankTransferController extends Controller
{

    public function index(Request $request)
    {

        if (\Auth::user()->can('manage bank transfer')) {

            if (request()->query('main_type') == 2) {
                $account = new BankAccountTwo;
            } else {
                $account = new BankAccount;
            }

            if (applyBranch()) {
                $account = $account->where('branch_id', applyBranch())->get()->pluck('holder_name', 'id');
            } else {
                if (request()->query('main_type') == 2) {
                    $account = BankAccountTwo::get()->pluck('holder_name', 'id');
                } else {
                    $account = BankAccount::get()->pluck('holder_name', 'id');
                }
            }


            $account->prepend(__('Select Account'), '');

            if (request()->query('main_type') == 2) {
                $query = new BankTransferTwo;
            } else {
                $query = new BankTransfer;
            }


            if (!empty($request->date)) {
                $date_range = explode('to', $request->date);
                $query->whereBetween('date', $date_range);
            }

            if (!empty($request->f_account)) {
                $query->where('from_account', '=', $request->f_account);
            }
            if (!empty($request->t_account)) {
                $query->where('to_account', '=', $request->t_account);
            }

            if (applyBranch()) {
                $transfers = $query->join('bank_accounts', function ($join) {
                    $join->on('bank_transfers.from_account', '=', 'bank_accounts.id');
                    $join->on('bank_transfers.to_account', '=', 'bank_accounts.id');
                })->select('bank_transfers.*')->get();
            } else {
                $transfers = $query->get();
            }
            return view('bank-transfer.index', compact('transfers', 'account'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create bank transfer')) {
            if (request()->query('main_type') == 2) {
                $account = BankAccountTwo::get()->pluck('holder_name', 'id');
            } else {
                $account = BankAccount::get()->pluck('holder_name', 'id');
            }
            if (applyBranch()) {
                if (request()->query('main_type') == 2) {
                    $bankAccount = BankAccountTwo::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->where('branch_id', applyBranch())->get()->pluck('name', 'id');
                } else {
                    $bankAccount = BankAccount::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->where('branch_id', applyBranch())->get()->pluck('name', 'id');
                }
            } else {
                if (request()->query('main_type') == 2) {
                    $bankAccount = BankAccountTwo::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->get()->pluck('name', 'id');
                } else {
                    $bankAccount = BankAccount::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->get()->pluck('name', 'id');
                }
            }

            return view('bank-transfer.create', compact('bankAccount'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create bank transfer')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'from_account' => 'required|numeric',
                    'to_account' => 'required|numeric',
                    'amount' => 'required|numeric',
                    'date' => 'required',
                    'description' => 'required'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            if (request()->input('main_type') == 2) {
                $transfer                 = new BankTransferTwo();
            } else {
                $transfer                 = new BankTransfer();
            }

            $transfer->from_account   = $request->from_account;
            $transfer->to_account     = $request->to_account;
            $transfer->amount         = $request->amount;
            $transfer->date           = $request->date;
            $transfer->payment_method = 0;
            $transfer->reference      = $request->reference;
            $transfer->description    = $request->description;
            $transfer->created_by     = \Auth::user()->creatorId();
            $transfer->save();

            $branch_id = getBankBranch($request->from_account);
            $this->generateJournalsTransaction($request->amount, $branch_id, $transfer->id, [$transfer->from_account, $transfer->to_account]);

            Utility::bankAccountBalance($request->from_account, $request->amount, 'debit');

            Utility::bankAccountBalance($request->to_account, $request->amount, 'credit');

            return redirect()->route('bank-transfer.index', ['main_type' => request()->input('main_type')])->with('success', __('Amount successfully transfer.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit bank transfer')) {
            if (request()->query('main_type') == 2) {
                $transfer = BankTransferTwo::where('id', $id)->first();
                $bankAccount = BankAccountTwo::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            } else {
                $transfer = BankTransfer::where('id', $id)->first();
                $bankAccount = BankAccount::select('*', \DB::raw("CONCAT(bank_name,' ',holder_name) AS name"))->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            }


            return view('bank-transfer.edit', compact('bankAccount', 'transfer'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit bank transfer')) {
            if (request()->input('main_type') == 2) {
                $transfer = BankTransferTwo::find($id);
            } else {
                $transfer = BankTransfer::find($id);
            }
            $validator = \Validator::make(
                $request->all(),
                [
                    'from_account' => 'required|numeric',
                    'to_account' => 'required|numeric',
                    'amount' => 'required|numeric',
                    'date' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            Utility::bankAccountBalance($transfer->from_account, $transfer->amount, 'credit');
            Utility::bankAccountBalance($transfer->to_account, $transfer->amount, 'debit');

            $transfer->from_account   = $request->from_account;
            $transfer->to_account     = $request->to_account;
            $transfer->amount         = $request->amount;
            $transfer->date           = $request->date;
            $transfer->payment_method = 0;
            $transfer->reference      = $request->reference;
            $transfer->description    = $request->description;
            $transfer->save();

            $branch_id = getBankBranch($request->from_account);
            $this->generateJournalsTransaction($request->amount, $branch_id, $transfer->id, [$transfer->from_account, $transfer->to_account], true);

            Utility::bankAccountBalance($request->from_account, $request->amount, 'debit');
            Utility::bankAccountBalance($request->to_account, $request->amount, 'credit');

            return redirect()->route('bank-transfer.index', ['main_type' => request()->input('main_type')])->with('success', __('Amount successfully transfer updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete bank transfer')) {
            // if($transfer->created_by == \Auth::user()->creatorId())
            // {
            if (request()->query('main_type') == 2) {
                $transfer = BankTransferTwo::find($id);
                BankTransferTwo::find($id)->delete();
            } else {
                $transfer = BankTransfer::find($id);
                BankTransfer::find($id)->delete();
            }



            Utility::bankAccountBalance($transfer->from_account, $transfer->amount, 'credit');
            Utility::bankAccountBalance($transfer->to_account, $transfer->amount, 'debit');

            return redirect()->route('bank-transfer.index', ['main_type' => request()->query('main_type')])->with('success', __('Amount transfer successfully deleted.'));
            //}
            // else
            // {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }




    private function generateJournalsTransaction($cost, $branch_id, $transfer_id, $accounts, $mode = false)
    {

        if ($mode) {
            $JournalEntry = JournalEntry::where('auto_ref_id', $transfer_id)->get()->first();
            if ($JournalEntry) {
                JournalEntry::find($JournalEntry->id)->delete();
                JournalItem::where('journal', $JournalEntry->id)->delete();
            }
        }
        $latestItem = JournalEntry::get()->last();
        if (is_null($latestItem)) {
            $latestItem = 1;
        } else {
            $latestItem->id += 1;
        }

        $journal = JournalEntry::create(['date' => date('Y-m-d'), 'reference' => 'BNK', 'description' => 'Auto Created Journal', 'journal_id' => $latestItem, 'created_by' => auth()->user()->id, 'branch_id' => $branch_id,  'status' => 1, 'auto_ref_id' => $transfer_id, 'journal_type' => 2]);
        // $op1 = JournalItem::create(['journal' => $journal->id , 'account' => 47 , 'description' => 'Auto Journal Item' , 'debit' => $cost , 'credit' => 0]);
        $op = JournalItem::create(['journal' => $journal->id, 'account' => getChartsOfAccountId($accounts[0]), 'description' => 'Auto Journal Item', 'debit' => 0, 'credit' => $cost]);
        $op2 = JournalItem::create(['journal' => $journal->id, 'account' =>  getChartsOfAccountId($accounts[1]), 'description' => 'Auto Journal Item', 'debit' => $cost, 'credit' => 0]);

        return ($op && $op2) ? true : false;
    }
}
