<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use  Kutia\Larafirebase\Facades\Larafirebase;


use App\Http\Controllers\Controller\notification;
use App\Models\Employee;
use App\Models\NotificationCustom;
use App\Models\User;
use Illuminate\Http\Request;

class firebaseController extends Controller
{
    public function storeToken(Request $request)
    {
        //   $this->validate($request,['fcm_token' => 'required']);

        $update_token = User::where('id', auth()->user()->id)->update(['fcm_token' => $request->token]);
        return response()->json(['Success' => 'Token saved']);
    }

    public static function notifyUsers($data)
    {



        if (!isset($data['type']) || $data['type'] == 0) {
            # All Employees
            $tokens = User::where('type', 'employee')->pluck('fcm_token', 'id')->toArray();
        } elseif ($data['type'] == 1) {
            # My Team
            $myTeam = Employee::where('report_to', auth()->user()->id)->pluck('user_id')->toArray();

            $tokens = User::whereIn('id', $myTeam)->pluck('fcm_token', 'id')->toArray();
        } elseif ($data['type'] == 2) {
            # Branch
            $myTeam = Employee::where('branch_id', GetEmployee(auth()->user()->id)->branch_id)->pluck('user_id')->toArray();

            $tokens = User::whereIn('id', $myTeam)->pluck('fcm_token', 'id')->toArray();
        }

        foreach ($tokens as $key => $token) {
            $notification = NotificationCustom::create([
                'user_id' => $key,
                'title'   => $data['title'],
                'content' => $data['content'],
                'url' => $data['url'],
                'message_id' => $data['id'],
                'type' => $data['type'] ?? 0,

            ]);


            Larafirebase::withTitle($data['title'])
                ->withBody($data['content'])
                ->withClickAction($data['url'])

                ->withAdditionalData([
                    // 'color' => '#rrggbb',
                    'badge' => 0,
                ])
                // ->sendMessage([$token]);
                ->sendNotification([$token]);
        }
    }




    // public static function sendMessage($tokens, $data)
    // {
    //     foreach ($tokens as $token) {
    //         $user = admin::where('fcm_token', $token)->get()[0];

    //         $notification = notification::create([
    //             'message' => $data['message'],
    //         ]);


    //                 Larafirebase::withTitle($data['title'])
    //                     ->withBody($data['message'])
    //                     ->sendMessage([$token]);

    //         }
    //     }
    // }



    // apiKey: "AIzaSyCs_0AWd0VQdztsOKByggIFp_ZymlKVnzQ",
    // authDomain: "employeeerp-666a2.firebaseapp.com",
    // projectId: "employeeerp-666a2",
    // storageBucket: "employeeerp-666a2.appspot.com",
    // messagingSenderId: "665054819308",
    // appId: "1:665054819308:web:63703f043120a3cff0c6c9",
    // measurementId: "G-C8XP2RMGXV"


}
