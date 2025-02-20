<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Auth;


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
    Route::get('/group-page', [DashboardController::class, 'showGroup'])->name('show.group');
    //route to check group
    Route::get('/groups/check', [GroupController::class, 'checkUserGroups'])->name('checkGroups');
    //route to add members to the group
    Route::post('/groups/addmembers', [GroupController::class, 'addMember'])->name('addMember');
    //route to display all the members of the group
    Route::get('/groups/showmembers', [GroupController::class, 'showMembers'])->name('showmembers');
});


