<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomJournalSettings;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CustomJournalSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (\Auth::user()->can('manage customJournalsSettings')  ) {

            $model = new CustomJournalSettings();

            if (applyBranch()) {

                $model = $model->where('branch_id', applyBranch());
            }

            $data = $model->get();

            return view('journalsCustomSettings.index', compact('data'));
        } else {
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
        if (\Auth::user()->can('create customJournalsSettings')  ) {

            $branches = GetBranchesForMenu();

            if (applyBranch()) {
                $users = Employee::where('branch_id', applyBranch())->pluck('name','user_id')->toArray();

            }else{
                $users = Employee::pluck('name','user_id')->toArray();

            }


            return view('journalsCustomSettings.create', compact('branches','users'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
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

        try{
        $validatedData = $request->validate([
            'user_id' => 'required',
            'from' => 'required|date',
            'count' => 'required|numeric|min:1|max:30',
            'branch_id' => 'required'
        ]);

        $validatedData['added_by'] = auth()->user()->id;
        $validatedData['from'] = date('Y-m',strtotime($validatedData['from']));

         if($this->validateCustomJournalSettings($validatedData) > 0){
            return redirect()->back()->with('error', 'error In Your Data , time slots intersected to the previous assigned period to this employee');
         }

            CustomJournalSettings::create($validatedData);
            return redirect()->route('customJournalSettings.index')->with('success', 'Journal custom Settings created successfully!');
        }catch(\Exception $e){
            Log::error($e->getMessage().'||'.$e->getLine());
            return redirect()->back()->with('error', 'error Occur try Again');

        }



    }


    public function changeStatus($id)
    {
        if (\Auth::user()->can('edit customJournalsSettings')  ) {

            $data = CustomJournalSettings::find($id);

             $status = ($data->status == 0)?1:0;

             CustomJournalSettings::where('id',$id)->update(['status' => $status]);

            return redirect()->route('customJournalSettings.index')->with('success', 'Journal custom Settings status updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (\Auth::user()->can('delete customJournalsSettings')  ) {

            CustomJournalSettings::find($id)->delete();

            return redirect()->route('customJournalSettings.index')->with('success', 'Journal custom Settings deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }


    private function validateCustomJournalSettings($data)
    {
        // $tmp  = [];
        // $tmp[] =  CustomJournalSettings::where(['user_id' => $data['user_id'], 'status' => 1, 'from' => $data['from'], 'to' => $data['to']])
        // ->count();

        // $tmp[] =  CustomJournalSettings::where(['user_id' => $data['user_id'], 'status' => 1, 'from' => $data['from'], 'to' => $data['to']])
        // ->whereBetween('from', [$data['from'], $data['to']])
        // ->count();


        // $tmp[] =  CustomJournalSettings::where(['user_id' => $data['user_id'], 'status' => 1, 'from' => $data['from'], 'to' => $data['to']])
        // ->whereBetween('to', [$data['from'], $data['to']])
        // ->count();
        // $result = true;
        // foreach ($tmp as $key => $value) {
        //     if($value > 0){
        //         $result = false;
        //         break;
        //     }
        //     return $result;
        // }

          return CustomJournalSettings::where(['user_id' => $data['user_id'], 'status' => 1])->where('from', 'LIKE', '%'.$data['from'].'%')->count();
         }

}
