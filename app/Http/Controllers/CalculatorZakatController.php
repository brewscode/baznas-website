<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorZakatController extends Controller
{
    public function index() {
        return view('view_calculator');
    }
}
