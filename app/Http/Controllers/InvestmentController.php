<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    public function index()
    {

        if (\Auth::user()->can('manage investments')) {
            $investments = App(Investment::class);

            if (Request()->has('name')) {
                $investments = $investments->where('name', 'like', '%' . Request()->name . '%');
            }

            if (Request()->has('from') && !is_null(Request()->from)) {
                $investments =  $investments->where('date', '>=', Request()->from);
            }


            if (Request()->has('to') && !is_null(Request()->to)) {
                $investments =  $investments->where('date', '<=', Request()->to);
            }

            $investment = new Investment;
            if (applyBranch()) {
                $investments = $investment->where('branch_id', applyBranch())->paginate(15);
            } else {
                $investments = $investment->paginate(15);
            }

            $names = Investment::distinct('name')->pluck('name', 'name')->toArray();

            return view('investments.index', compact('investments', 'names'));
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create investments')) {
            $branches = GetBranchesForMenu();

            return view('investments.create',compact('branches'));
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'branch_id' => 'required'
        ]);

        $investment = Investment::create($validatedData);

        return redirect()->route('investments.index')->with('success', 'Investment created successfully!');
    }

    public function show(Investment $investment)
    {
        return view('investments.show', compact('investment'));
    }

    public function edit(Investment $investment)
    {
        if (\Auth::user()->can('edit investments')) {
            $branches = GetBranchesForMenu();
            return view('investments.edit', compact('investment','branches'));
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }

    public function update(Request $request, Investment $investment)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'branch_id' => 'required'
        ]);

        $investment->update($validatedData);

        return redirect()->route('investments.index')->with('success', 'Investment updated successfully!');
    }

    public function destroy(Investment $investment)
    {
        if (\Auth::user()->can('delete investments')) {
            $investment->delete();

            return redirect()->route('investments.index')->with('success', 'Investment deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
}
