<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\DashboardWallet;
use App\Models\GroupJoinRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function showDash(){
        //checks the database for the user if the user has a dashboard wallet linked to them
        $dashboardWallet = DashboardWallet::where('user_id', auth()->id())->first();
        $groups = Group::latest()->take(4)->withCount('admin', 'members')->get();
        
        $pendingRequest = GroupJoinRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->with(['group'])
            ->get();

        return view('osusu-pages.dashboard', [
            'dashboardWallet' => $dashboardWallet,
            'groups' => $groups,
            'pendingRequest' => $pendingRequest
        ]);
    }

}
