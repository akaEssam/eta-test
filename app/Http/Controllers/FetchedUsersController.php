<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class FetchedUsersController extends Controller
{
    //
    public function __invoke ()
    {
        set_time_limit(900000);
        $response = Http::asForm()->get('https://uptown.lemonzestapps.com/api/get-users')->collect();

        foreach ($response['content'] as $key => $value) {

           DB::table('users_fetched_api')->insert($value);

        }
        dd('Data Inserted');
    }

}
