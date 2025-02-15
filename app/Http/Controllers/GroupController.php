<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class GroupController extends Controller
{
    public function createGroup(Request $request)
    {
        
        $request->validate([
            'group_name' => 'required|string|max:255|unique:groups,group_name',
        ]);


        $user = Auth::user(); // Get the authenticated user

        // Check if the group name already exists in the database
        $groupExists = false;

        if($groupExists){
            // Display error message on the form
            session()->flash('danger');
            return view('osusu-pages.dashboard');
        }

        // Create the group
        $group = Group::create([
            'group_name' => $request->group_name,
            'created_by' => $user->id,
            'admin_id' => $user->id, // Assign the current user as the admin
        ]);

        // Add the creator as an admin
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);

        // Create the shared wallet
        $wallet = GroupWallet::create([
            'group_id' => $group->id,
            'balance' => 0.00,
        ]);
        
        // Redirect the user to the group page
        return redirect()->route('show.group');
    }

    public function checkUserGroups()
    {
        $user = Auth::id(); // Get the authenticated user's ID

        // Get groups where the user is the admin
        $groups = Group::where('created_by', $user)->get(); 

        // Pass the groups to the view
        return view('osusu-pages.group', compact('groups'));
    }

}


