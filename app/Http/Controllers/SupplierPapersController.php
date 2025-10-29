<?php

namespace App\Http\Controllers;

use App\Exports\CustomReports\Suppliers_papersExport;
use App\Models\SuppliersPapers;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SupplierPapersController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage SuppliersPapers') || true) {
            $SuppliersPapers = new SuppliersPapers;

            if (applyBranch()) {

                $SuppliersPapers = $SuppliersPapers->where('branch_id', applyBranch());
            }

            $SuppliersPapers = $SuppliersPapers->get();

            return view('arkanReports.suppliers_papers.index', compact('SuppliersPapers'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create SuppliersPapers') || true) {

            $branches = GetBranchesForMenu();
            return view('arkanReports.suppliers_papers.create',compact('branches'));

        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create SuppliersPapers') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'amount' => 'required',
                    'branch_id' => 'required'

                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $SuppliersPapers = new SuppliersPapers();
            $SuppliersPapers->name = $request->name;
            $SuppliersPapers->amount = $request->amount;
            $SuppliersPapers->description = $request->description;
            $SuppliersPapers->created_by = \Auth::user()->creatorId();
            $SuppliersPapers->branch_id = $request->branch_id;
            $SuppliersPapers->save();

            return redirect()->route('suppliers-papers.index')->with('success', __('Customer Papers successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show()
    {
        //
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit SuppliersPapers') || true) {
            $SuppliersPapers = SuppliersPapers::find($id);

            return view('arkanReports.suppliers_papers.edit', compact('SuppliersPapers'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit SuppliersPapers') || true) {
            $SuppliersPapers = SuppliersPapers::find($id);
           // if ($SuppliersPapers->created_by == \Auth::user()->creatorId()) {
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

                $SuppliersPapers->name           = $request->name;
                $SuppliersPapers->amount         = $request->amount;
                $SuppliersPapers->description    = $request->description;
                $SuppliersPapers->save();

                return redirect()->route('suppliers-papers.index')->with('success', __('Customers Papers successfully updated.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete SuppliersPapers') || true) {
            $SuppliersPapers = SuppliersPapers::find($id);
            // if ($SuppliersPapers->created_by == \Auth::user()->creatorId()) {
                $SuppliersPapers->delete();

                return redirect()->route('suppliers-papers.index')->with('success', __('SuppliersPapers successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function export()
    {
        $name = 'Suppliers_Papers_' . date('Y-m-d i:h:s');
        $data = Excel::download(new Suppliers_papersExport, $name . '.xlsx');
        ob_end_clean();

        return $data;
    }

}
