<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddmembersController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\GroupPaymentController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\GroupJoinRequestController;



Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('show.dash'); // Redirect authenticated users to the dashboard
    }
    return redirect()->route('show.login'); // Redirect unauthenticated users to the login page
});


//route for showing the register page and login page
Route::get('/register', [AuthController::class, 'showRegister'])->name('show.register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');


//post request for submitting the form
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//to display the dashboard
Route::middleware(['auth'])->group(function () {
    //route to show dashboard
    Route::get('/dashboard', [DashboardController::class, 'showDash'])->name('show.dash');

    //route to create group
    Route::post('/groups', [GroupController::class, 'createGroup'])->name('createGroup');

    //route to show group
    Route::get('/group-page', [GroupController::class, 'showGroup'])->name('show.group');

    //route to add members to a group
    Route::post('group/addmembers', [AddmembersController::class, 'addMember'])->name('addMember');

    //route to remove members from a group
    Route::post('group/removemembers', [AddmembersController::class, 'removeMember'])->name('removeMember');

    Route::post('group/leave', [AddmembersController::class, 'leaveGroup'])->name('leave.group');

    Route::post('group/closegroup', [GroupController::class, 'CloseGroup'])->name('close.group');

    //to show the notifciations page
    Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');

    //route to carry out the invitation acceptance request
    Route::post('group/acceptinvitations', [InvitationController::class, 'accept'])->name('accept.invite');

    //route to carry out the invitation decline request
    Route::post('group/declineinvitations', [InvitationController::class, 'decline'])->name('decline.invite');

    //route to carryout payin
    Route::post('group/payin', [GroupPaymentController::class, 'payIn'])->name('pay.in');

    //route to carryout payout
    Route::post('group/payout', [GroupPaymentController::class, 'payOut'])->name('pay.out');

    //route to show the transactions
    Route::get('group/transactions', [GroupPaymentController::class, 'showTransactions'])->name('show.transactions');

    //route to show all available groups so a user can request to join
    Route::get('/groups', [GroupController::class, 'allGroups'])->name('all.groups');

    Route::post('/join-request', [GroupJoinRequestController::class, 'store'])->name('group.join.request');

    Route::post('/join-request/approve', [GroupJoinRequestController::class, 'approve'])->name('group.join.approve');
    Route::post('/join-request/decline', [GroupJoinRequestController::class, 'decline'])->name('group.join.decline');

    //route to show the the deposit page
    Route::get('/deposit', [DepositController::class, 'showDeposit'])->name('show.deposit');
    Route::post('/initiate', [DepositController::class, 'initialize'])->name('deposit.initiate');
    Route::get('/payment/callback', [DepositController::class, 'callback'])->name('payment.callback');

    //route to set withdrawl position
    Route::post('/withdraw-Position', [GroupPaymentController::class, 'setWithdrawalPosition'])->name('withdraw.position');

    //route to show all transactions
    Route::get('/all-transaction', [TransactionsController::class, 'showTransactions'])->name('all.transactions');

    Route::get('/profile', [ProfileController::class, 'showprofile'])->name('show.profile');
    Route::post('/profile-update', [ProfileController::class, 'updateProfile'])->name('update.profile');

    Route::get('/transfer', [TransferController::class, 'showtransfer'])->name('show.transfer') ;
    Route::post('/intialise-transfer', [TransferController::class, 'intialisetransfer'])->name('transfer');

});


