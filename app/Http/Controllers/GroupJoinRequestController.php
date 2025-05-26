<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use App\Models\GroupJoinRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GroupJoinRequestController extends Controller
{
    //
   // Send a request to join a group
    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id'
        ]);


        $groupId = $request->input('group_id');
        $user = Auth::user();

        $existingRequest = GroupJoinRequest::where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return redirect()->back()->with('danger', 'Join request already sent for this group.');
        }

        $anyGroupMember = GroupMember::where('user_id', $user->id)->exists();

        if ($anyGroupMember) {
            return redirect()->back()->with('danger', 'You are a member of a group.' );
        }

        GroupJoinRequest::create([
            'group_id' => $request->group_id,
            'user_id' => $user->id,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('status', 'Join request sent.');
    }


    public function approve( Request $request)
    {
        // Find the request by ID
        $groupJoinRequest = GroupJoinRequest::findOrFail( $request->request_id);

        // Count current members in the group
        $memberCount = GroupMember::where('group_id', $groupJoinRequest->group_id)->count();

        // Check if limit has been reached
        if ($memberCount >= 5) {
            return redirect()->back()->with('error', 'Maximum amount of members met.');
        }

        // Check if the user already belongs to any group
        $existingGroupMember = GroupMember::where('user_id', $groupJoinRequest->user_id)->first();

        if ($existingGroupMember) {
        // Check if the user is already a member of the requested group
        if ($existingGroupMember->group_id == $groupJoinRequest->group_id) {
            return redirect()->back()->with('error', 'User is already a member of this group.');
        }

        // Check if the user belongs to any other group (not the requested one)
        return redirect()->back()->with('error', 'User is already a member of another group.');
        }


        GroupMember::create([
            'group_id' =>  $groupJoinRequest->group_id,
            'user_id' =>  $groupJoinRequest->user_id,
            'role' => 'Member'
        ]);

          // Update invitation status
         $groupJoinRequest->update(['status' => 'accepted']);

        return redirect()->back()->with('status', 'You have approved the join request!');
    }

    public function decline(Request $request)
        {
            // Find the request by ID
            $groupJoinRequest = GroupJoinRequest::findOrFail( $request->request_id);

            // Decline the request

            $groupJoinRequest->update(['status' => 'declined']);


            // Redirect back with a message
            return redirect()->back()->with('error', 'Join request declined.');
    }

}
