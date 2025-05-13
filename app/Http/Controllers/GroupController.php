<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupWallet;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Models\GroupJoinRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class GroupController extends Controller
{
    // This function is used to create a group
    public function createGroup(Request $request)
    {
       // validates the group name to make sure it's not duplicated
        $request->validate([
            'group_name' => 'required|string|max:255|unique:groups,group_name',
            'description' => 'required|string|max:500',
            'total_amount' => 'required|numeric|min:1', // Ensure it's a positive number
            'duration' => 'required|integer|min:1', // Ensure it's a positive number
            'duration_unit' => 'required|in:days,weeks,months',// Only accept these units
            'contribution_frequency' => 'required|in:daily,weekly,monthly',
            'contribution_amount' => 'required|numeric|min:1',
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
            'description' => $request->description,
            'total_amount' => $request->total_amount, // Total amount is contribution amount multiplied by duration
            'contribution_frequency' => $request->contribution_frequency,
            'contribution_amount' => $request->contribution_amount,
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

    // This function is used to show the group page
    public function showGroup(){
        $userId = Auth::id();

        // Fetch groups where the user is an active member plus the group admin
        $groups = Group::whereHas('members', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['members.user', 'wallet']) // Eager load members and their user details, plus wallet
            ->get();

        // Fetch transactions for each group the user is a member of or the creator
        $transactions = Transactions::whereIn('group_id', $groups->pluck('id'))
            ->orderBy('created_at', 'desc')  // Optional: order transactions by date
            ->paginate(4);

        //to get all groups
        $group = $groups->first(); 

        //to show target amount for the progression bar
        if ($group) {
            $totalTarget = $group->total_amount;
            $totalContributed = GroupWallet::where('group_id', $group->id)->sum('balance');

            $groupProgress = $totalTarget > 0 ? ($totalContributed / $totalTarget) * 100 : 0;
        } else {
            $groupProgress = 0;
        }

        //to display and fetch individual withdrwal position
        $positionsSet = $group ? $group->members->every(function($member) {
            return !is_null($member->withdrawal_position);
        }) : false;

        if($group) {
           $withdrawnCount = $group->members->where('has_withdrawn', true)->count();
            $nextPosition = $withdrawnCount + 1;


            $loggedInUserId = auth()->id();
            $loggedInMember = $group->members->firstWhere('user_id', $loggedInUserId);

            // Check if the logged-in user is a member of the group thrn show the
            $isMyTurn = false;
            if ($loggedInMember && $loggedInMember->withdrawal_position == $nextPosition && !$loggedInMember->has_withdrawn) {
                $isMyTurn = true;
            }

            //to get the next payout date
            $startdate = Carbon::parse($group->start_date);
            $withdraw = $loggedInMember->withdrawal_position;
            $duru = $group->duration_days;
            $nextPayoutDate = $startdate->copy()->addDays($withdraw * $duru);
        } else {
            $isMyTurn = false;
            $nextPayoutDate = null;
        }

        return view('osusu-pages.group', compact('groups', 'transactions','groupProgress', 'positionsSet', 'isMyTurn', 'nextPayoutDate'));
    }

    // This function is used to close the group (admin can close the group)
    public function CloseGroup(Request $request)
    {
        $groupId = $request->input('group_id');

        //Get the group
        $group = Group::with('members')->findOrFail($groupId);

        //Check if the authenticated user is the admin of the group
        if (Auth::id() === $group->admin_id) {
            $membersUserIds = GroupMember::where('group_id', $groupId)->pluck('user_id');

            $contributionsExist = Transactions::where('group_id', $groupId)
                ->whereIn('user_id', $membersUserIds)
                ->exists();

            if ($contributionsExist) {
                return back()->with('error', 'You cannot close the group. Some members have already contributed.');
            }

            //closes the group
            $group->delete(); // or use $group->update(['status' => 'closed']);

            return back()->with('status', 'Group has been closed successfully.');
        }

        //Check if there are still members in the group
        if ($group->members()->exists()) {
            return back()->with('error', 'You cannot close this group. Some members are still in the group.');
        }

    }

    //to show all the group on the dashboard page
    public function allGroups()
    {
        $groups = Group::latest()->withCount('members')->paginate(12);

        $pendingRequest = GroupJoinRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->with(['group'])
            ->get();

        return view('osusu-pages.allgroups', compact('groups', 'pendingRequest'));
    }

}


