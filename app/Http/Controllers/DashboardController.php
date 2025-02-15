<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function showDash(){
        return view('osusu-pages.dashboard');
    }

    public function showGroup(){
        return view('osusu-pages.group');
    }
}
