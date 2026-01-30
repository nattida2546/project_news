<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ จำนวนข่าว และพนักงาน
        $newsCount = News::count();
        $employeeCount = Employee::count();

        // ✅ ยอดเข้าชมทั้งหมด
        $totalViews = News::sum('views');

        // ✅ ยอดเข้าชมวันนี้ (ดูจากวันที่อัปเดตล่าสุด)
        $todayViews = News::whereDate('updated_at', now()->toDateString())->sum('views');

        // ✅ จำนวนข่าวต่อเดือน (ปีปัจจุบัน)
        $newsByMonth = News::select(
                DB::raw('COUNT(id) as count'),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_year')
            ->orderBy('month_year', 'ASC')
            ->get();

        // ✅ ยอดเข้าชมต่อเดือน (รวมทุกข่าว)
        $viewsByMonth = News::select(
                DB::raw('SUM(views) as total_views'),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_year')
            ->orderBy('month_year', 'ASC')
            ->get();

        // ✅ ชื่อเดือนภาษาไทย
        $monthNames = [
            '01'=>'ม.ค.', '02'=>'ก.พ.', '03'=>'มี.ค.', '04'=>'เม.ย.', '05'=>'พ.ค.', '06'=>'มิ.ย.',
            '07'=>'ก.ค.', '08'=>'ส.ค.', '09'=>'ก.ย.', '10'=>'ต.ค.', '11'=>'พ.ย.', '12'=>'ธ.ค.'
        ];

        // ✅ เตรียมข้อมูลสำหรับกราฟ “จำนวนข่าว”
        $newsChart = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $newsChart[date('Y')."-$month"] = 0;
        }
        foreach ($newsByMonth as $record) {
            $newsChart[$record->month_year] = $record->count;
        }

        $chartLabels = [];
        $chartDataNews = [];
        foreach ($newsChart as $monthYear => $count) {
            [$year, $month] = explode('-', $monthYear);
            $chartLabels[] = $monthNames[$month] . ' ' . substr($year, -2);
            $chartDataNews[] = $count;
        }

        // ✅ เตรียมข้อมูลสำหรับกราฟ “ยอดเข้าชม”
        $viewsChart = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $viewsChart[date('Y')."-$month"] = 0;
        }
        foreach ($viewsByMonth as $record) {
            $viewsChart[$record->month_year] = $record->total_views;
        }

        $chartDataViews = [];
        foreach ($viewsChart as $monthYear => $views) {
            $chartDataViews[] = $views;
        }

        // ✅ ส่งข้อมูลไปหน้า dashboard
        return view('admin.dashboard', [
            'newsCount' => $newsCount,
            'employeeCount' => $employeeCount,
            'totalViews' => $totalViews,
            'todayViews' => $todayViews,
            'chartLabels' => json_encode($chartLabels, JSON_UNESCAPED_UNICODE),
            'chartDataNews' => json_encode($chartDataNews, JSON_UNESCAPED_UNICODE),
            'chartDataViews' => json_encode($chartDataViews, JSON_UNESCAPED_UNICODE),
        ]);
    }
}
