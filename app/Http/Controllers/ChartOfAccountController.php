<?php

namespace App\Http\Controllers;

use App\Exports\ChartOfAccountExport;
use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountLatestSubType;
use App\Models\ChartOfAccountLatestSubTypeTwo;
use App\Models\ChartOfAccountSubType;
use App\Models\ChartOfAccountTwo;
use App\Models\ChartOfAccountType;
use App\Models\ChartOfAccountTypeTwo;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ChartOfAccountController extends Controller
{

    public function index()
    {
        if (\Auth::user()->can('manage chart of account')) {
            // $types = ChartOfAccountType::get();

            // $chartAccounts = [];
            // foreach ($types as $type) {
            //     $accounts = ChartOfAccount::where('type', $type->id)->get()->map(function ($item) {
            //         if ((\Auth::user()->lang) == 'ar') {
            //             $item['name'] = $item['name_ar'];
            //         }
            //         return $item;
            //     });

            //     $chartAccounts[$type->name] = $accounts;
            // }

            $chartAccounts = [];
            $types = [];

            return view('chartOfAccount.index', compact('chartAccounts', 'types'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $types = ChartOfAccountTypeTwo::get()->pluck('name', 'id');
        } else {
            $types = ChartOfAccountType::get()->pluck('name', 'id');
        }
        $types->prepend('--', 0);

        return view('chartOfAccount.create', compact('types'));
    }


    public function store(Request $request)
    {

        if (\Auth::user()->can('create chart of account')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'name_ar' => 'required',
                    'type' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $code = $this->getAutoNumber($request->child_sub_type);
            if (is_null($code)) {

                return redirect()->back()->with('error', __('Error in generation code , try again'));
            }

            if (request()->filled('main_type') && request()->query('main_type') == 2) {

                $account              = new ChartOfAccountTwo();
            } else {
                $account              = new ChartOfAccount();
            }

            $account->name        = $request->name;
            $account->name_ar     = $request->name_ar;
            $account->code        = $code;
            $account->type        = $request->type;
            $account->sub_type    = $request->sub_type;
            $account->child_sub_type  = $request->child_sub_type;
            $account->description = $request->description;
            $account->is_enabled  = isset($request->is_enabled) ? 1 : 0;
            $account->created_by  = \Auth::user()->creatorId();
            $account->save();

            return redirect()->route('chart-of-account.index', ['main_type' => request()->query('main_type', 1)])->with('success', __('Account successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function show(ChartOfAccount $chartOfAccount)
    {
        //
    }


    public function edit($chartOfAccount)
    {
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $chartOfAccount = ChartOfAccountTwo::find($chartOfAccount);
            $types = ChartOfAccountTypeTwo::get()->pluck('name', 'id');
        } else {
            $chartOfAccount = ChartOfAccount::find($chartOfAccount);
            $types = ChartOfAccountType::get()->pluck('name', 'id');
        }
        $types->prepend('--', 0);

        return view('chartOfAccount.edit', compact('chartOfAccount', 'types'));
    }


    public function update(Request $request, $chartOfAccount)
    {
        if (\Auth::user()->can('edit chart of account')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'name_ar' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }



            if (request()->filled('main_type') && request()->input('main_type') == 2) {

                $chartOfAccount = ChartOfAccountTwo::find($chartOfAccount);
            } else {
                $chartOfAccount = ChartOfAccount::find($chartOfAccount);
            }
            if ($request->has('category')) {
                $category = $request->category;
            } else {
                $category = $chartOfAccount->category;
            }


            $chartOfAccount->name        = $request->name;
            // $chartOfAccount->code        = $request->code;
            $chartOfAccount->description = $request->description;
            $chartOfAccount->name_ar = $request->name_ar;
            // $chartOfAccount->child_sub_type  = $request->child_sub_type;
            $chartOfAccount->is_enabled  = isset($request->is_enabled) ? 1 : 0;
            $chartOfAccount->save();

            return redirect()->route('chart-of-account.index', ['main_type' => request()->input('main_type', 1)])->with('success', __('Account successfully updated.'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }


    public function destroy($chartOfAccount)
    {
        if (\Auth::user()->can('delete chart of account')) {

            if (request()->filled('main_type') && request()->query('main_type') == 2) {
                $chartOfAccount = ChartOfAccountTwo::find($chartOfAccount);
            } else {
                $chartOfAccount = ChartOfAccount::find($chartOfAccount);
            }


            $info = $this->beforeDelete($chartOfAccount->id);

            $chartOfAccount->delete();

            $this->afterDelete($info['ChartOfAccountIds'], $info['code']);

            return redirect()->route('chart-of-account.index', ['main_type' => request()->query('main_type', 1)])->with('success', __('Account successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getSubType(Request $request)
    {
        $types = ChartOfAccountSubType::where('type', $request->type)->get()->pluck('name', 'id')->toArray();

        return response()->json($types);
    }


    public function getChieldSubType(Request $request)
    {
        $types = ChartOfAccountLatestSubType::where('type', $request->subType)->get()->pluck('name', 'id')->toArray();

        return response()->json($types);
    }


    private function getAutoNumber($subTypeId)
    {
        $code = null;
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $item = ChartOfAccountLatestSubTypeTwo::find($subTypeId);
        } else {
            $item = ChartOfAccountLatestSubType::find($subTypeId);
        }

        if (!is_null($item->code)) {
            if (request()->filled('main_type') && request()->query('main_type') == 2) {
                $count = ChartOfAccountTwo::where('child_sub_type', $subTypeId)->count();
            } else {
                $count = ChartOfAccount::where('child_sub_type', $subTypeId)->count();
            }


            if ($count == 0) {
                $code = (int)$item->code + 1;
            } else {
                if (request()->filled('main_type') && request()->query('main_type') == 2) {
                    $item = ChartOfAccountTwo::where('child_sub_type', $subTypeId)->get()->last();
                } else {
                    $item = ChartOfAccount::where('child_sub_type', $subTypeId)->get()->last();
                }
                $code = (int)$item->code + 1;
            }
        }

        return $code;
    }


    private function beforeDelete($id)
    {
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $ChartOfAccount = ChartOfAccountTwo::find($id);
            $ChartOfAccounts = ChartOfAccountTwo::where(['child_sub_type' => $ChartOfAccount->child_sub_type])->where('id', '>', $id)->pluck('id')->toArray();
        } else {
            $ChartOfAccount = ChartOfAccount::find($id);
            $ChartOfAccounts = ChartOfAccount::where(['child_sub_type' => $ChartOfAccount->child_sub_type])->where('id', '>', $id)->pluck('id')->toArray();
        }


        $code = $ChartOfAccount->code;
        return ['code' => $code, 'ChartOfAccountIds' => $ChartOfAccounts];
    }

    private function afterDelete($ids, $code)
    {
        try {
            if (request()->filled('main_type') && request()->query('main_type') == 2) {
                foreach ($ids as $key => $id) {
                    ChartOfAccountTwo::where(['id' => $id])->update(['code' => $code]);
                    $code++;
                }
            } else {
                foreach ($ids as $key => $id) {
                    ChartOfAccount::where(['id' => $id])->update(['code' => $code]);
                    $code++;
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in update charts of Accounts codes' . explode('|', $ids));
        }
    }


    public function export()
    {
        $name = 'chart_of_accounts-' . date('Y-m-d') . 'xlsx';
        return Excel::download(new ChartOfAccountExport(), 'chart-of-accounts.xlsx');
    }



    public function createAutoChartOfAccount($name, $id, $childTypeId = 52)
    {

        $code = $this->getAutoNumber($childTypeId);
        if (is_null($code)) {

            return false;
        }

        if (request()->query('main_type') == 2 || request()->input('main_type') == 2) {
            $account = new ChartOfAccountTwo();
        } else {
            $account = new ChartOfAccount();
        }


        $account->name = $name;
        $account->name_ar = $name;
        $account->code = $code;
        $account->type = 1;
        $account->sub_type = 1;
        $account->child_sub_type = $childTypeId;
        $account->description = 'Banking Chart of Account';
        $account->is_enabled = 1;
        $account->created_by = \Auth::user()->creatorId();
        $account->source_id = $id;
        $account->save();

        return true;
    }


    public function updateAutoChartOfAccount($source_id, $name)
    {
        ChartOfAccount::where('source_id', $source_id)->update(['name' => $name, 'name_ar' => $name]);
        return true;
    }

    public function delete($source_id)
    {
        if (request()->query('main_type') == 2) {
            return ChartOfAccountTwo::where('source_id', $source_id)->delete();
        } else {
            return ChartOfAccount::where('source_id', $source_id)->delete();
        }
    }
}
