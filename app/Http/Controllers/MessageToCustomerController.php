<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Notifications\firebaseController;
use App\Models\MessagesToUser;
use Illuminate\Http\Request;

class MessageToCustomerController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage notifications') || true) {
            if (\Auth::user()->type == 'Hr manager') {
                $MessagesToUser =  new MessagesToUser;
            } else {
                $MessagesToUser = MessagesToUser::where('created_by', '=', \Auth::user()->creatorId());
            }
            $MessagesToUser = $MessagesToUser->orderby('id','desc')->get();

            return view('messagesToUsers.index', compact('MessagesToUser'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create notifications') || true) {

            return view('messagesToUsers.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create notifications') || true) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'content' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

           $data =  MessagesToUser::create(['title' => $request->title , 'content' => $request->content , 'created_by' => \Auth::user()->creatorId()]);


             $data = ['title' => $data->title, 'content' => $data->content , 'id' => $data->id , 'url' => route('messagesToUsers.show',$data->id) ];
             firebaseController::notifyUsers($data);

            return redirect()->route('messagesToUsers.index')->with('success', __('Message successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete notifications') || true) {
            $CustomerPapers = MessagesToUser::find($id);
            if ($CustomerPapers->created_by == \Auth::user()->creatorId()) {
                $CustomerPapers->delete();

                return redirect()->route('messagesToUsers.index')->with('success', __('Message successfully deleted.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
