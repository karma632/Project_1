<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupWallet;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class GroupController extends Controller
{
    public function createGroup(Request $request)
    {
       // validates the group name to make sure it's not duplicated
        $request->validate([
            'group_name' => 'required|string|max:255|unique:groups,group_name',
            'duration' => 'required|integer|min:1', // Ensure it's a positive number
            'duration_unit' => 'required|in:days,weeks,months' // Only accept these units
        ]);


        // Convert duration to days
        $duration = $request->duration;
        if ($request->duration_unit === 'weeks') {
            $duration *= 7; // Convert weeks to days
        } elseif ($request->duration_unit === 'months') {
            $duration *= 30; // Approximate conversion
        }

        // Get the authenticated user
        $user = Auth::user();

        $hasGroup = Group::where('admin_id', $user->id)->exists();

        // Check if the user is already a member of any group
        $belongstoGroup = GroupMember::where('user_id', $user->id)->exists();


        if($hasGroup) {
            session()->flash('danger', 'You can only create one group');
            return redirect()->route('show.dash');
        }

        if($belongstoGroup) {
            session()->flash('danger', 'You already belong to a group' );
            return redirect()->route('show.dash');
        }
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
            'duration_days' => $duration, // Store duration in days
            'start_date' => now(),
        ]);

        // Add the creator as an admin
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'Admin',
        ]);

        // Create the shared wallet
        $wallet = GroupWallet::create([
            'group_id' => $group->id,
            'balance' => 0.00,
        ]);

        // Redirect the user to the group page
        return redirect()->route('show.group')->with('status', 'Group created successfully.');
    }

    public function showGroup(){
    $userId = Auth::id();

    // Fetch groups where the user is an active member (including creator)
    $groups = Group::whereHas('members', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with(['members.user', 'wallet']) // Eager load members and their user details, plus wallet
        ->get();

        // Fetch transactions for each group the user is a member of or the creator
    $transactions = Transactions::whereIn('group_id', $groups->pluck('id'))
        ->orderBy('created_at', 'desc')  // Optional: order transactions by date
        ->paginate(5);

    return view('osusu-pages.group', compact('groups', 'transactions'));
    }

}


