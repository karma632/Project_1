<?php

namespace App\Http\Controllers;

use App\Models\DashboardWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function showDash(){
        //checks the database for the user if the user has a dashboard wallet linked to them
        $dashboardWallet = DashboardWallet::where('user_id', auth()->id())->first();

        return view('osusu-pages.dashboard', [
            'dashboardWallet' => $dashboardWallet,
        ]);
    }

}
