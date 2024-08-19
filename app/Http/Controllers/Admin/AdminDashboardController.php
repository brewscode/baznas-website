<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ZakatPayment;
use Carbon\Carbon;
use Coderflex\Laravisit\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /*
        Fungsi menampilkan dashboard admin
    */
    public function index()
    {
        $countPost = Post::where('post_type', 'post')->count();
        $visitorData = Post::withTotalVisitCount()->get();
        $totalVisitor = 0;
        foreach ($visitorData as $item) {
            $totalVisitor += $item->visit_count_total;
        }
        $todayVisitor = Visit::whereDate('created_at', Carbon::today())->count();
        $totalZakat = ZakatPayment::where('status', 'completed')->sum('amount');
        $postPopularAllTime = Post::where('post_type', 'post')
            ->where('is_active', true)
            ->popularAllTime()
            ->limit(5)
            ->get();

        $dataZakat = DB::select("SELECT
                CAST(DATE_FORMAT(created_at, '%Y') AS UNSIGNED) pyear,
                CAST(DATE_FORMAT(created_at, '%m') AS UNSIGNED) pmonth,
                sum(amount) AS amount
                FROM zakat_payments
                WHERE STATUS = 'completed'
                GROUP BY
                CAST(DATE_FORMAT(created_at, '%Y') AS UNSIGNED),
                CAST(DATE_FORMAT(created_at, '%m') AS UNSIGNED)");

        $period = now()->subMonths(11)->monthsUntil(now());
        $startPeriod = $period->startDate;
        $endPeriod = $period->endDate;
        $dataPeriod = [];
        $dataZakatPerPeriod = [];

        foreach ($period as $date) {
            $dataPeriod[] = $date->shortMonthName;
        }

        foreach ($period as $date) {
            $zakat = collect($dataZakat)->where('pyear', $date->year)->where('pmonth', $date->month)->first();
            $dataZakatPerPeriod[] = $zakat ? $zakat->amount : 0;
        }

        return view('dashboard_admin.dashboard', compact('countPost', 'totalVisitor', 'todayVisitor', 'totalZakat', 'postPopularAllTime', 'dataPeriod', 'dataZakatPerPeriod', 'startPeriod', 'endPeriod'));
    }
}
