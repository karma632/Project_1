<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use App\Models\GroupInvitation;
use App\Models\GroupJoinRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    //controller to show the notifications page
    public function index()
    {
        $user = Auth::user();

        $invitations = GroupInvitation::where('user_id', Auth::id())
                                        ->where('status', 'pending')
                                        ->with('group')
                                        ->get();
        // Check if the user is an admin of any group
        $adminGroup = Group::where('admin_id', $user->id)->first();
        $joinRequests = [];

    if ($adminGroup) {
        $joinRequests = GroupJoinRequest::where('group_id', $adminGroup->id)
            ->where('status', 'pending')
            ->with(['user', 'group'])
            ->get();
    }

    return view('osusu-pages.notifications', compact('invitations', 'joinRequests'));
    }

    //controller to accept an invitation
    public function accept(Request $request)
    {
        $user = Auth::user();

        $invitation = GroupInvitation::findOrFail($request->invitation_id);

        if ($invitation->status !== 'pending') {
            return redirect()->back()->with('error', 'Invitation already responded to.');
        }

         // Count current members in the group
        $memberCount = GroupMember::where('group_id', $invitation->group_id)->count();

        // Check if limit has been reached
        if ($memberCount >= 4) {
            return redirect()->route('invitations.index')->with('error', 'This group is already full. You cannot join.');
        }

        $anyGroupMember = GroupMember::where('user_id', $user->id)->exists();

        if ($anyGroupMember) {
            return redirect()->back()->with('error', 'You are a member of the group.' );
        }


        // Add to group
        GroupMember::create([
            'group_id' => $invitation->group_id,
            'user_id' => $invitation->user_id,
            'role' => 'Member'
        ]);


        // Update invitation status
        $invitation->update(['status' => 'accepted']);

        return redirect()->route('show.group', $invitation->group_id)
            ->with('status', 'You have joined the group!');
    }

    //controller to decline an invitation
    public function decline(Request $request)
    {
        $invitation = GroupInvitation::findOrFail($request->invitation_id);

        if ($invitation->status !== 'pending') {
            return redirect()->back()->with('error', 'Invitation already responded to.');
        }

        $invitation->update(['status' => 'declined']);

        return redirect()->back()->with('error', 'Invitation declined.');
    }

}
