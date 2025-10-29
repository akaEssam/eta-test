<?php

namespace App\Http\Controllers;


class SwitchLoginController extends Controller
{
    public function __invoke($id)
    {
        $id = \Crypt::decrypt($id);
        
        if(auth()->user()->type == "Main"){
        
            session()->put('main_id', auth()->user()->id);
        }else{
            session()->forget('main_id');
        } 
            

         Auth()->loginUsingId($id);
      
        return redirect(url('/'));
        
    }
}
