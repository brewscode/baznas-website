<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /*
        Fungsi menampilkan dashboard admin
    */
    public function index()
    {
        return view('dashboard_admin.dashboard');
    }
}
