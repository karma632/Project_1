<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use App\Models\GroupInvitation;
use Illuminate\Support\Facades\Notification;
use App\Notifications\GroupMemberNotification;

class AddmembersController extends Controller
{
    //function to add members by sending an invitation
    public function addMember(Request $request)
    {
        // Validate the request
        $request->validate([
        'group_id' => 'required|exists:groups,id',
        'user_email' => 'required|email'
    ]);

    $groupId = $request->input('group_id');
    $email = $request->input('user_email');

    $user = User::where('email', $email)->first();

    if (!$user) {
        return redirect()->back()->with('error', 'No user found with this email.');
    }

    // Check if already invited
    $existingInvite = GroupInvitation::where('group_id', $groupId)
        ->where('user_id', $user->id)
        ->where('status', 'pending')
        ->first();

    if ($existingInvite) {
        return redirect()->back()->with('error', 'User has already been invited.');
    }

    if (!$user) {
            return redirect()->back()->with('error', 'No user found with this email.');
        }

       // Check if the user is a member of any group
    $anyGroupMember = GroupMember::where('user_id', $user->id)->exists();

    // Check if the user is already a member of this specific group
    $existingMember = GroupMember::where('group_id', $groupId)->where('user_id', $user->id)->exists();

    // Check if user is already in any group
    if ($anyGroupMember) {
        if ($existingMember) {
            return redirect()->back()->with('error', 'User is already a member of this group.');
        }
        return redirect()->back()->with('error', 'User is already a member of a group.' );
    }

    // Count how many users are currently in the group
    $memberCount = GroupMember::where('group_id', $groupId)->count();

    if ($memberCount >=5 ) {
        return redirect()->back()->with('error', 'You can only have 5 members in a group.');
    }

    // Send the invitation
    GroupInvitation::create([
        'group_id' => $groupId,
        'user_id' => $user->id,
        'status' => 'pending'
    ]);

    return redirect()->back()->with('status', 'Invitation sent successfully!');


}

    //function to remove members from a group (only the group admin can do this)
    public function removeMember(Request $request)
    {
        $groupId = $request->input('group_id');
        $userIdToRemove = $request->input('user_id');
        $authUserId = auth()->id();

        $group = Group::findOrFail($groupId);
        $isAdmin = $group->admin_id === $authUserId;

        //Check if member has contributed
        $hasContributed = GroupMember::where('group_id', $groupId)
            ->where('user_id', $userIdToRemove)
            ->where('has_contributed', true) // adjust based on your contribution logic
            ->exists();

        // If admin is removing member
        if ($isAdmin) {
            if ($hasContributed) {
                return back()->with('error', 'Cannot remove member who has already contributed.');
            }

            GroupMember::where('group_id', $group->id)
                ->where('user_id', $userIdToRemove)
                ->delete();

            return back()->with('status', 'Member removed successfully.');
        }
    }


    //function for a member to leave a group
    public function leaveGroup(Request $request)
    {
        $groupId = $request->input('group_id');
        $userIdToRemove = $request->input('user_id');
        $authUserId = auth()->id();

        $group = Group::findOrFail($groupId);
        $isAdmin = $group->admin_id === $authUserId;

        //Check if member has contributed
        $hasContributed = GroupMember::where('group_id', $groupId)
            ->where('user_id', $userIdToRemove)
            ->where('has_contributed', true) // adjust based on your contribution logic
            ->exists();

        // If admin is removing member
        if (!$isAdmin) {
            if ($hasContributed) {
                return back()->with('error', 'Cannot leave, You already contributed!');
            }

            GroupMember::where('group_id', $group->id)
                ->where('user_id', $userIdToRemove)
                ->delete();

            return back()->with('status', 'You have successfully left the group.');
        }
    }

}
