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

        // ✅ ยอดเข้าชมวันนี้
        $todayViews = News::whereDate('created_at', now()->toDateString())
                          ->sum('views');

        // ✅ จำนวนข่าวต่อเดือน (ปีปัจจุบัน)
        $newsByMonth = News::select(
                DB::raw('COUNT(id) as count'),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_year')
            ->orderBy('month_year', 'ASC')
            ->get();

        // ✅ เตรียมข้อมูลสำหรับกราฟ
        $monthNames = [
            '01'=>'ม.ค.', '02'=>'ก.พ.', '03'=>'มี.ค.', '04'=>'เม.ย.', '05'=>'พ.ค.', '06'=>'มิ.ย.',
            '07'=>'ก.ค.', '08'=>'ส.ค.', '09'=>'ก.ย.', '10'=>'ต.ค.', '11'=>'พ.ย.', '12'=>'ธ.ค.'
        ];

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $chartData[date('Y')."-$month"] = 0;
        }

        foreach ($newsByMonth as $record) {
            $chartData[$record->month_year] = $record->count;
        }

        $labels = [];
        $data = [];
        foreach ($chartData as $monthYear => $count) {
            [$year, $month] = explode('-', $monthYear);
            $labels[] = $monthNames[$month] . ' ' . substr($year, -2);
            $data[] = $count;
        }

        return view('admin.dashboard', [
            'newsCount' => $newsCount,
            'employeeCount' => $employeeCount,
            'totalViews' => $totalViews,
            'todayViews' => $todayViews,
            'chartLabels' => json_encode($labels, JSON_UNESCAPED_UNICODE),
            'chartData' => json_encode($data, JSON_UNESCAPED_UNICODE),
        ]);
    }
}
