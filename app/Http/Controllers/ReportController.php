<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /*
        Fungsi menampilkan data report
    */
    public function index(Request $request)
    {
        $data = Report::select('id', 'name', 'type', 'date', 'total_download', 'url', 'created_at', 'updated_at')
            ->paginate(10);
        
        return view('view_report', compact('data'));
    }
}
