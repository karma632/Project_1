<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    //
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
        $group->users()->updateExistingPivot($user->id, ['has_contributed' => true]);


        // Log the transaction
        Transactions::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'type' => 'pay_in',
            'amount' => $amount,
            'description' => "Payment into group {$group->group_name}",
        ]);



        return redirect()->back()->with('status', 'Contribution made successfully!');
    }

    public function payOut(User $user, Group $group, $amount)
    {
        $groupWallet = $group->groupWallet;

        if (!$groupWallet || $groupWallet->balance < $amount) {
            return response()->json(['error' => 'Group has insufficient funds'], 400);
        }

        // Deduct from group wallet
        $groupWallet->balance -= $amount;
        $groupWallet->save();

        // Fetch user's dashboard wallet
        $dashboardWallet = $user->dashboardWallet;

        if (!$dashboardWallet) {
            return response()->json(['error' => 'Dashboard wallet not found'], 404);
        }

        // Add to user dashboard wallet
        $dashboardWallet->balance += $amount;
        $dashboardWallet->save();

        // Mark user as withdrawn in pivot
        $group->users()->updateExistingPivot($user->id, ['has_withdrawn' => true]);

        // Log transaction
        Transactions::create([
            'user_id' => $user->id,
            'group_id' => $group->id,
            'type' => 'pay_out',
            'amount' => $amount,
            'description' => "Payout from group {$group->name}",
        ]);

        return response()->json(['message' => 'Payout successful']);
    }


}
