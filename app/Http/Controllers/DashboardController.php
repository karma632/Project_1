<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Models\DashboardWallet;
use App\Models\GroupJoinRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\DashboardTransactions;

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

        // Retrieve transactions related to the user's groups
        $transactions = Transactions::whereIn('group_id', $groups->pluck('id'))
            ->orderBy('created_at', 'desc')  // Order transactions by creation date
            ->paginate(2);

        // Retrieve dashboard transactions (assuming this is related to the user)
        $dashboardTransactions = DashboardTransactions::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(1);

        return view('osusu-pages.dashboard', [
            'dashboardWallet' => $dashboardWallet,
            'groups' => $groups,
            'pendingRequest' => $pendingRequest,
            'transactions' => $transactions,  // Pass transactions data
            'dashboardTransactions' => $dashboardTransactions  // Pass dashboard transactions data
        ]);
    }

}
