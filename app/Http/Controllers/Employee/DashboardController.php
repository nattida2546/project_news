<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ ดึงจำนวนข่าวทั้งหมด (ไม่แยกคนโพสต์)
        $newsCount = News::count();

        // ✅ ยอดเข้าชมวันนี้ (ถ้ามีคอลัมน์ views)
        $todayViews = 0;
        if (\Schema::hasColumn('news', 'views')) {
            $todayViews = News::whereDate('created_at', now()->toDateString())
                              ->sum('views');
        }

        // ✅ นับจำนวนข่าวต่อเดือน (ปีปัจจุบัน)
        $counts = News::select(DB::raw('COUNT(id) as c'), DB::raw('MONTH(created_at) as m'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('m')
            ->pluck('c', 'm')
            ->toArray();

        $labelsTh = ['ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $counts[$i] ?? 0;
        }

        $chartLabels = json_encode($labelsTh, JSON_UNESCAPED_UNICODE);
        $chartData   = json_encode($data);

        return view('employee.dashboard', compact(
            'newsCount',
            'todayViews',
            'chartLabels',
            'chartData'
        ));
    }
}
