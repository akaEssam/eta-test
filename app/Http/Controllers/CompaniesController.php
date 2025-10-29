<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (\Auth::user()->can('manage company')) {
            $companies = Company::all();
            return view('companies.index')->with('companies', $companies);
        } else {
            dd('test');
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (\Auth::user()->can('create company')) {
            return view('companies.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (\Auth::user()->can('create company')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'name_en' => 'required',
                    'name_ar' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $company             = new Company();
            $company->name_en       = $request->name_en;
            $company->name_ar       = $request->name_ar;
            $company->created_by = \Auth::user()->creatorId();
            $company->created_at = \Auth::user()->creatorId();
            $company->save();

            return redirect()->route('companies.index')->with('success', __('Company  successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (\Auth::user()->can('edit company')) {
            $company = Company::find($id);
            return view('companies.edit')->with('company', $company);
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Company $company)
    {
        if (\Auth::user()->can('edit company')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name_en' => 'required',
                    'name_ar' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $company->name_en = $request->name_en;
            $company->name_ar = $request->name_ar;




            $company->save();

            return redirect()->route('companies.index')->with('success', __('Company successfully updated.'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Company $company)
    {
        if (\Auth::user()->can('delete company')) {
            $company->delete();

            return redirect()->route('companies.index')->with('success', __('Company successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
