<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;

class GroupPaymentController extends Controller
{
    //function to handle payment into a group wallet
    // This function allows a user to contribute funds to a group wallet
    public function payIn(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        // Retrieve user and group based on IDs from the request
        $user = User::findOrFail($request->user_id);
        $group = Group::findOrFail($request->group_id);
        $amount = $group->contribution_amount;

       //$contributionAmount = $group->contribution_amount;
        $totalContributed = $group->wallet->balance;
        $target = $group->total_amount;

         // Stop payment if group target already reached
        if ($totalContributed >= $target) {
            return redirect()->back()->with('error', 'Target amount already reached. No further contributions allowed.');
        }

        // Retrieve the user's wallet and check if it has enough balance
        $userWallet = $user->dashboardWallet;
        if (!$userWallet || $userWallet->balance < $amount) {
            return redirect()->back()->with('error', 'Insufficient funds.');
        }

        // Deduct amount from user's dashboard wallet
        $userWallet->balance -= $amount;
        $userWallet->save();

        // Retrieve the group's wallet
        $groupWallet = $group->wallet;

        // Add the amount to the group's wallet
        $groupWallet->balance += $amount;
        $groupWallet->save();


        // Mark user as contributed to the group
        GroupMember::where('group_id', $group->id)
                ->where('user_id', $user->id)
                ->update(['has_contributed' => true]);



        // Log the transaction
        Transactions::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'type' => 'Pay_in',
            'amount' => $amount,
            'description' => "Payment into group {$group->group_name}",
        ]);



        return redirect()->back()->with('status', 'Contribution made successfully!');
    }

    //function to set withdrawal position
    public function setWithdrawalPosition(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'withdrawal_position' => 'required|array',
        ]);

        foreach ($request->withdrawal_position as $groupMemberId => $position) {
            GroupMember::where('id', $groupMemberId)
                ->where('group_id', $request->group_id) // extra safety check
                ->update(['withdrawal_position' => $position]);
        }

        return back()->with('success', 'Withdrawal positions updated successfully.');

    }

    // Function to handle payout
    // This function allows a user to withdraw funds from a group wallet
    public function payOut(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $group = Group::findOrFail($request->group_id);
        $amount = $group->target_amount;
        $today = Carbon::now();

        if (!$group->start_date) {
            return redirect()->back()->with('error', 'Group start date is not set.');
        }

        $withdrawnCount = GroupMember::where('group_id', $group->id)
            ->where('has_withdrawn', true)
            ->count();

        $nextPayoutDate = Carbon::parse($group->start_date)->addDays($withdrawnCount * $group->duration_days);

        if ($today->lt($nextPayoutDate)) {
            return redirect()->back()->with('error', 'It\'s not yet time to withdraw.');
        }

        $nextEligibleMember = GroupMember::where('group_id', $group->id)
            ->where('withdrawal_position', $withdrawnCount + 1)
            ->first();

        if (!$nextEligibleMember || $nextEligibleMember->user_id != $user->id) {
            return redirect()->back()->with('error', 'You are not next in line to withdraw.');
        }

        if ($nextEligibleMember->has_withdrawn) {
            return redirect()->back()->with('error', 'You have already withdrawn from this group.');
        }

        $groupWallet = $group->wallet;
        if (!$groupWallet || $groupWallet->balance < $amount) {
            return redirect()->back()->with('error', 'Insufficient funds in group wallet.');
        }

        $groupWallet->balance -= $amount;
        $groupWallet->save();

        $userWallet = $user->dashboardWallet;
        if (!$userWallet) {
            return redirect()->back()->with('error', 'User dashboard wallet not found.');
        }

        $userWallet->balance += $amount;
        $userWallet->save();

        $nextEligibleMember->has_withdrawn = true;
        $nextEligibleMember->save();

        Transactions::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'type' => 'Pay_out',
            'amount' => $amount,
            'description' => "Withdrawal from group {$group->group_name}",
        ]);

        return redirect()->back()->with('status', 'Withdrawal successful!');
    }
}
