<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Resignation;
use App\Models\User;
use Illuminate\Http\Request;

class ResignationsController extends Controller
{
    public function index()
    {
        $resegnations = Resignation::with('employee')->where('notice_date', '!=', null)->orderBy('notice_date', 'asc')->get();
        return view('resignations.index')->with([
            'resignations' => $resegnations,
        ]);
    }

    public function end(Request $request)
    {
        $data = $this->validate($request, [
            'resignation_id' => 'required',
            'resignation_date' => 'required'
        ]);

        $update = Resignation::where('id', $request->resignation_id)->update([
            'resignation_date' => $request->resignation_date
        ]);

        if ($update) {
            $deactivateUser = User::where('id', Resignation::find($request->resignation_id)->created_by)->update(['is_active' => 0]);

            return redirect()->back()->with('success', 'Employee has been terminated');
        } else {
            return redirect()->back()->with('error', 'Permission denied');
        }
    }
}
