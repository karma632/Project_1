<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\GroupMemberNotification;

class AddmembersController extends Controller
{
    public function addMember(Request $request)
    {
        // Validate the request
        $request->validate([
            'group_id' => 'required|exists:groups,id', // Ensure the group exists
            'user_email' => 'required|email' // Ensure the email belongs to a registered user
        ]);

        $groupId = $request->input('group_id');
        $email = $request->input('user_email');

        // Find the user by email
        $user = User::where('email', $email)->first();

        // Check if user exists with the email provided
        if (!$user) {
            return redirect()->back()->with('error', 'No user found with this email.');
        }

       // Check if the user is a member of any group
        $anyGroupMember = GroupMember::where('user_id', $user->id)->exists();

        // Check if the user is already a member of this specific group
        $existingMember = GroupMember::where('group_id', $groupId)->where('user_id', $user->id)->exists();

        if ($anyGroupMember) {
            if ($existingMember) {
                return redirect()->back()->with('error', 'User is already a member of this group.');
            }
            return redirect()->back()->with('error', 'User is already a member of a group.');
        }else {
            // If the user is not a member of any group, add them to the group
            GroupMember::create([
                'group_id' => $groupId,
                'user_id' => $user->id,
                'role' => 'member',
            ]);
        }

        //makes sure the user can only add 5 members to the group
        $existingMember = GroupMember::where('group_id', $groupId)->count();
        if ($existingMember > 5) {
            return redirect()->back()->with('error', 'You can only add 5 members to this group');
        }

        return redirect()->back()->with('status', 'Member added successfully.');
    }



}
