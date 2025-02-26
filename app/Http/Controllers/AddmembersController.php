<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Http\Request;

class AddmembersController extends Controller
{
    public function addMember(Request $request)
    {
        // Validate the request
        $request->validate([
            'group_id' => 'required|exists:groups,id', // Ensure the group exists
            'user_email' => 'required|email|exists:users,email' // Ensure the email belongs to a registered user
        ]);

        $groupId = $request->input('group_id');
        $email = $request->input('user_email');

        // Find the user by email
        $user = User::where('email', $email)->first();

       // Check if the user is a member of any group
        $anyGroupMember = GroupMember::where('user_id', $user->id)->exists();

        // Check if the user is already a member of this specific group
        $existingMember = GroupMember::where('group_id', $groupId)->where('user_id', $user->id)->exists();

        if ($anyGroupMember) {
            if ($existingMember) {
                return redirect()->back()->with('error', 'User is already a member of this group.');
            }
            return redirect()->back()->with('error', 'User is already a member of a group.');
        }

        if (!$user) {
            return redirect()->back()->with('error', 'No user found with this email.');
        }

        // Add the user to the group as a member
        GroupMember::create([
            'group_id' => $groupId,
            'user_id' => $user->id,
            'role' => 'member',
        ]);

        return redirect()->back()->with('status', 'Member added successfully.');
    }

   

}
