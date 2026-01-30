<?php 

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ ดึงจำนวนข่าวทั้งหมด
        $newsCount = News::count();

        // ✅ ยอดเข้าชมทั้งหมด
        $totalViews = 0;
        if (\Schema::hasColumn('news', 'views')) {
            $totalViews = News::sum('views');
        }

        // ✅ ยอดเข้าชมวันนี้ (นับจาก updated_at เพราะ increment views จะอัปเดตเวลา)
        $todayViews = 0;
        if (\Schema::hasColumn('news', 'views')) {
            $todayViews = News::whereDate('updated_at', now()->toDateString())
                              ->sum('views');
        }

        // ✅ นับจำนวนข่าวต่อเดือน (ปีปัจจุบัน)
        $newsCounts = News::select(
                DB::raw('COUNT(id) as total_news'),
                DB::raw('MONTH(created_at) as month')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('total_news', 'month')
            ->toArray();

        // ✅ นับยอดเข้าชมต่อเดือน (รวมทุกข่าว)
        $viewsCounts = News::select(
                DB::raw('SUM(views) as total_views'),
                DB::raw('MONTH(created_at) as month')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('total_views', 'month')
            ->toArray();

        // ✅ ป้ายชื่อเดือน (ภาษาไทย)
        $labelsTh = ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];

        $newsData  = [];
        $viewsData = [];
        for ($i = 1; $i <= 12; $i++) {
            $newsData[]  = $newsCounts[$i] ?? 0;
            $viewsData[] = $viewsCounts[$i] ?? 0;
        }

        $chartLabels   = json_encode($labelsTh, JSON_UNESCAPED_UNICODE);
        $chartDataNews = json_encode($newsData);
        $chartDataViews = json_encode($viewsData);

        return view('employee.dashboard', compact(
            'newsCount',
            'totalViews',
            'todayViews',
            'chartLabels',
            'chartDataNews',
            'chartDataViews'
        ));
    }
}
