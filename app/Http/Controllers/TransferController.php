<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DashboardWallet;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\DashboardTransactions;

class TransferController extends Controller
{
    //
    public function showDeposit()
    {
        return view('osusu-pages.depositpage');
    }


    public function handleCallback(Request $request)
    {
        
    }

}

