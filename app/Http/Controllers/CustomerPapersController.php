<?php

namespace App\Http\Controllers;

use App\Exports\CustomReports\Customer_papersExport;
use App\Models\CustomerPapers;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CustomerPapersController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage CustomerPapers') || true) {
            $CustomerPaperss = new CustomerPapers;

            if (applyBranch()) {

                $CustomerPaperss = $CustomerPaperss->where('branch_id', applyBranch());
            }

            $CustomerPaperss = $CustomerPaperss->get();

            return view('arkanReports.customers_papers.index', compact('CustomerPaperss'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create CustomerPapers') || true) {
            $branches = GetBranchesForMenu();
            return view('arkanReports.customers_papers.create',compact('branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create CustomerPapers') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'amount'     => 'required',
                    'branch_id' => 'required'
                 ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $CustomerPaperss = new CustomerPapers();
            $CustomerPaperss->name = $request->name;
            $CustomerPaperss->amount  = $request->amount;
            $CustomerPaperss->description = $request->description;
            $CustomerPaperss->created_by  = \Auth::user()->creatorId();
            $CustomerPaperss->branch_id = $request->branch_id;
            $CustomerPaperss->save();

            return redirect()->route('customers-papers.index')->with('success', __('Customer Papers successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show ()
    {
        //
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit CustomerPapers') || true) {
            $CustomerPapers = CustomerPapers::find($id);
            $branches = GetBranchesForMenu();

            return view('arkanReports.customers_papers.edit', compact('CustomerPapers','branches'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit CustomerPapers') || true) {
            $CustomerPapers = CustomerPapers::find($id);
            // if ($CustomerPapers->created_by == \Auth::user()->creatorId()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'name' => 'required',
                        'amount' => 'required',
                     ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $CustomerPapers->name           = $request->name;
                $CustomerPapers->amount         = $request->amount;
                $CustomerPapers->description    = $request->description;
                $CustomerPapers->save();

                return redirect()->route('customers-papers.index')->with('success', __('Customers Papers successfully updated.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete CustomerPapers') || true) {
            $CustomerPapers = CustomerPapers::find($id);
            // if ($CustomerPapers->created_by == \Auth::user()->creatorId()) {
                $CustomerPapers->delete();

                return redirect()->route('customers-papers.index')->with('success', __('CustomerPapers successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function export()
    {
        $name = 'Customer_Papers_' . date('Y-m-d i:h:s');
        $data = Excel::download(new Customer_papersExport, $name . '.xlsx'); ob_end_clean();

        return $data;
    }
}
