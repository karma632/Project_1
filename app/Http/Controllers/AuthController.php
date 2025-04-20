<?php

namespace App\Http\Controllers;

use App\Models\DashboardWallet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\Config\Exception\ValidationException;
use Redirect;

class AuthController extends Controller
{
    //handles the get request to show this pages
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    //to handle the logic behind the register and login form
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users',
            'password'=> 'required|string|min:8|confirmed'
        ]);

        //creates a new user
        $user = User ::create($validated);

        //used login because we are not verifying the info to login
        Auth::login($user);

        session()->flash('success', 'Registration successful!');

        return redirect()->route('show.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required|string'
        ]);

        //attempt used because we want to login with the info thy have provided via the registe form
        if (Auth::attempt($validated)) {
        $request->session()->regenerate();

        // Create the Dashboard wallet after login
        $user = Auth::user();
        // Get the logged-in user
        $dashwallet = DashboardWallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 100000.00] // Default balance
        );

        \Log::info('Wallet Balance:', ['balance' => $dashwallet->balance]);

        return redirect()->route('show.dash');
    }

        throw \Illuminate\Validation\ValidationException::withMessages([
            'message' => 'Sorry incorrect Credentials'
        ]);

    }

    public function logout(Request $request)
    {
        //function that logs the user out
        Auth::logout();

        //to remove all data from a session
        $request->session()->invalidate();
        $request->session()->regenerate(); // to regenerate the csrf token for the new session for security

        return redirect()->route('show.login');
    }
}
