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
            'amount' => 'required|numeric|min:1',
        ]);

        // Retrieve user and group based on IDs from the request
        $user = User::findOrFail($request->user_id);
        $group = Group::findOrFail($request->group_id);
        $amount = $request->amount;

       $contributionAmount = $group->contribution_amount;
        $totalContributed = $group->wallet->balance;
        $target = $group->total_amount;

         // Stop payment if group target already reached
        if ($totalContributed >= $target) {
            return redirect()->back()->with('error', 'Target amount already reached. No further contributions allowed.');
        }

        // Check if amount matches the fixed contribution amount
        if ($amount != $contributionAmount) {
            return redirect()->back()->with('error', 'You must contribute exactly ₦' . number_format($contributionAmount, 2));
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

    // Function to handle payout
    // This function allows a user to withdraw funds from a group wallet
    public function payOut(Request $request)
    {
        // Validate the request data coming from the form
            $request->validate([
            'user_id' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
            'amount' => 'required|numeric|min:1',
        ]);

        // Retrieve user and group based on IDs from the request from the form
        // and the amount to be withdrawn
        // and the current date
        $user = User::findOrFail($request->user_id);
        $group = Group::findOrFail($request->group_id);
        $amount = $request->amount;
        $today = Carbon::now();

        //Check if group has a start date
        if (!$group->start_date) {
            return redirect()->back()->with('error', 'Group start date is not set.');
        }

        //Count how many members have already withdrawn
        $withdrawnCount = GroupMember::where('group_id', $group->id)
            ->where('has_withdrawn', true)
            ->count();

        //Calculate next eligible payout date
        $nextPayoutDate = Carbon::parse($group->start_date)->addDays($withdrawnCount * $group->duration_days);

        //Check if it's time to withdraw
        if ($today->lt($nextPayoutDate)) {
            return redirect()->back()->with('error', 'Its not yet time to withdraw.');
        }

        //Get the next eligible group member
        $nextEligibleMember = GroupMember::where('group_id', $group->id)
            ->where('withdrawal_position', $withdrawnCount + 1)
            ->first();

        if (!$nextEligibleMember || $nextEligibleMember->user_id != $user->id) {
            return redirect()->back()->with('error', 'You are not next in line to withdraw.');
        }

        //Check if already withdrawn
        if ($nextEligibleMember->has_withdrawn) {
            return redirect()->back()->with('error', 'You have already withdrawn from this group.');
        }

        //Get group wallet and ensure funds are enough
        $groupWallet = $group->wallet;
        if (!$groupWallet || $groupWallet->balance < $amount) {
            return redirect()->back()->with('error', 'Insufficient funds in group wallet.');
        }

        //Deduct from group wallet
        $groupWallet->balance -= $amount;
        $groupWallet->save();

        //Add to user dashboard wallet
        $userWallet = $user->dashboardWallet;
        if (!$userWallet) {
            return redirect()->back()->with('error', 'User dashboard wallet not found.');
        }

        $userWallet->balance += $amount;
        $userWallet->save();

        //Mark member as withdrawn
        $nextEligibleMember->has_withdrawn = true;
        $nextEligibleMember->save();

        //saves the transaction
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
