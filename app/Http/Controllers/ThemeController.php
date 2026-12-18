<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function change(Request $request){

        $request->validate(['theme'=> 'in:default,calm,cozy']); //only allow three themes

        if($request->theme === 'default'){
            // session()->forget('theme'); //remove theme to fall back to default

            //Forget the cookie (set it with 0 minutes to delete)
            // return back()->withCookie(Cookie::forget('theme'));

            //Set the 'default' theme in the cookie to ensure it's not forgotten
            return back()->withCookie(cookie('theme', 'default', 43200,));
        }else{
            // session(['theme' => $request->theme]); //store the selected theme to session (except default)

            //Store the selected theme in a cookie (valid for 30 days)
            return back()->withCookie(cookie('theme', $request->theme, 43200));
        }

        // //Redirect back to the previous page
        // return back();
    }
}
