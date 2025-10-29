<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Notifications\firebaseController;
use App\Models\MessagesToUser;
use App\Models\NotificationCustom;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function list(Request $request)
    {

        $notifications = NotificationCustom::where('user_id', \Auth::user()->id);

        if ($request->has('all')) {

            $notifications = $notifications->select('id', 'title', 'content', 'url')->paginate(15);
        } else {
            $notifications = $notifications->where('is_read', 0)->select('id', 'title', 'content', 'url')->paginate(15);
        }

        return response()->json(['data' => $notifications], 200);
    }


    public function markasRead($id)
    {

        $notifications = NotificationCustom::where(['user_id' =>  \Auth::user()->id, 'id' => $id])->update(['is_read' => 1]);

        return response()->json(['success' => 'Status updated'], 200);
    }



    public function store(Request $request)
    {
        if (\Auth::user()->type == "Team Leader" || GetEmployee(auth()->id())->is_teamleader) {

            $this->validate(
                $request,
                [
                    'title' => 'required',
                    'content' => 'required',
                    'type' => 'required'
                ]
            );

            $data =  MessagesToUser::create(['title' => $request->title, 'content' => $request->content, 'created_by' => auth()->user()->id]);

            $data = ['title' => $data->title, 'content' => $data->content, 'id' => $data->id, 'url' => route('messagesToUsers.show', $data->id), 'type' => $request->type];

            firebaseController::notifyUsers($data);

            return response()->json(['success' =>  __('Message successfully created.')], 200);
        } else {
            return response()->json(['errors' => 'Denied To Access Content'], 200);
        }
    }
}
