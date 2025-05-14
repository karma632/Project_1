<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Transactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\DashboardTransactions;


class TransactionsController extends Controller
{
    //
    public function showTransactions() {
          $groups = Group::latest()->take(4)->withCount('admin', 'members')->get();
        
        // Retrieve transactions related to the user's groups
        $transactions = Transactions::whereIn('group_id', $groups->pluck('id'))
            ->orderBy('created_at', 'desc')  // Order transactions by creation date
            ->paginate(2);

        // Retrieve dashboard transactions (assuming this is related to the user)
        $dashboardTransactions = DashboardTransactions::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(1);

        return view('osusu-pages.alltransactionspage', [
            'transactions' => $transactions,  // Pass transactions data
            'dashboardTransactions' => $dashboardTransactions  // Pass dashboard transactions data
        ]);


    }

}
