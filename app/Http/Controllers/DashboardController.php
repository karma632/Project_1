<?php

namespace App\Http\Controllers;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function showDash(){
        return view('osusu-pages.dashboard');
    }

    // public function showGroup(){
    //     return view('osusu-pages.group');
    // }

    public function showGroup()
    {
        // Get the logged-in user ID
        $user = Auth::id(); 

        // Fetch all groups created by or associated with the user then passing it to the create function
        $groups = Group::where('created_by', $user)->get();

        // Return the view with the groups
        return view('osusu-pages.group', compact('groups'));
    }

}
