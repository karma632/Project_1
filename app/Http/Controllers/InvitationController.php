<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use Illuminate\Http\Request;
use App\Models\GroupInvitation;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    //controller to show the notifications page
    public function index()
    {
        $invitations = GroupInvitation::where('user_id', Auth::id())
                        ->where('status', 'pending')
                        ->with('group')
                        ->get();

        return view('osusu-pages.notifications', compact('invitations'));
    }

    //controller to accept an invitation
    public function accept(Request $request)
    {
        $invitation = GroupInvitation::findOrFail($request->invitation_id);

        if ($invitation->status !== 'pending') {
            return redirect()->back()->with('error', 'Invitation already responded to.');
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
