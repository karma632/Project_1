<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DashboardTransactions;

class TransferController extends Controller
{
    //
    public function showtransfer()
    {
        return view('osusu-pages.transferpage');
    }

    public function intialisetransfer(Request $request)
    {
        // Validate the request data
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'bank_name' => 'required|in:Kuda,Zenith-Bank,Access-Bank,Opay',
            'account_number' => 'required|digits_between:10,12',
        ]);

        $user = auth()->user();
        $amount = $request->input('amount');
        $bankName = $request->input('bank_name');
        $accountNumber = $request->input('account_number');
        $userWallet = $user->dashboardWallet;
        $transferFee = 10; // Fixed transfer fee
        $reference = Str::random(10);
        $channel = 'transfer';

        $withdrawalAmount = $amount + $transferFee;

        if ($userWallet->balance < $withdrawalAmount) {
            return redirect()->back()->with('error', 'Insufficient balance for this transfer.');
        }

        $userWallet->balance -= $withdrawalAmount;
        $userWallet->save();

        DashboardTransactions::create([
            'user_id' => auth()->id(),
            'email' => $user->email,
            'account_number' => $accountNumber,
            'reference' => $reference,
            'amount' => $withdrawalAmount,
            'description' => 'Transfer to ' . $bankName,
            'status' => 'success',
            'channel' => $channel,
        ]);


        return redirect()->back()->with('status', 'Transfer of ₦' .$withdrawalAmount. ' successful to ' . $bankName);

    }
}
