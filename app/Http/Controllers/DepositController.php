<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DashboardWallet;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\DashboardTransactions;
use App\Services\PaystackService;

class DepositController extends Controller
{
    //payment with paystack
    protected $paystack;

    public function __construct(PaystackService $paystack)
    {
        $this->paystack = $paystack;
    }

    public function showDeposit()
    {
        return view('osusu-pages.depositpage');
    }

    public function initialize(Request $request)
    {
      $request->validate([
        'email' => 'required|email',
        'amount' => 'required|numeric|min:100',
        ]);

        $data = [
            'email' => $request->email,
            'amount' => $request->amount * 100, // Paystack requires the amount in kobo
            'callback_url' => route('payment.callback'),
        ];

        $response = $this->paystack->initializeTransaction($data);
        return redirect($response['data']['authorization_url']);
    }

   public function callback(Request $request)
    {
        $reference = $request->query('reference');

        // Use mock response for local dev without a reference
        if (app()->environment('local') && !$reference) {
            $paymentDetails = [
                'status' => 'success',
                'reference' => Str::random(10),
                'amount' => 10000,
                'customer' => [
                    'email' => 'test@example.com'
                ]
            ];
        } else {
            // Real verification with Paystack
            $response = $this->paystack->verifyTransaction($reference);

            if (!$response['status'] || $response['data']['status'] !== 'success') {
                return redirect()->route('show.deposit')->with('error', 'Payment verification failed.');
            }

            $paymentDetails = $response['data'];
        }

        // Save transaction
        DashboardTransactions::create([
            'user_id' => auth()->id(),
            'reference' => $paymentDetails['reference'],
            'email' => $paymentDetails['customer']['email'],
            'amount' => $paymentDetails['amount'] / 100,
            'description' => 'Deposit into wallet with paystack',
            'status' => 'success',
            'channel' => $paymentDetails['channel'] ?? 'paystack',
        ]);

        // Update or create wallet
        DashboardWallet::updateOrCreate(
            ['user_id' => auth()->id()],
            ['balance' => \DB::raw('balance + ' . ($paymentDetails['amount'] / 100))]
        );

        return redirect()->route('show.dash')->with('status', 'Payment successful! Your account has been credited.');
    }
}