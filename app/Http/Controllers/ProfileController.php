<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //
    public function showprofile(){
        return view('osusu-pages.myaccountpage');
    }

    public function updateProfile(Request $request){
        $user_id = Auth::user()->id;
        $user = User::findOrFail($user_id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->state = $request->input('state');

        $user->update();
        return redirect()->back()->with('status', 'Profile updated successfully');

    }
}
