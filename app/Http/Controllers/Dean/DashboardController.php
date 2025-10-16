<?php

namespace App\Http\Controllers\Dean;

use App\Http\Controllers\Controller;
use App\Models\RequestForm;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ จำนวนคำร้องทั้งหมด
        $totalRequests = RequestForm::count();

        // ✅ จำนวนคำร้องในเดือนปัจจุบัน
        $currentMonthRequests = RequestForm::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ✅ สรุปจำนวนคำร้องรายเดือน
        $requestsByMonth = RequestForm::select(
                DB::raw('COUNT(id) as count'),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year")
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('month_year')
            ->orderBy('month_year', 'ASC')
            ->get();

        // ✅ เตรียมข้อมูลสำหรับ Chart.js
        $monthNames = [
            '01' => 'ม.ค.', '02' => 'ก.พ.', '03' => 'มี.ค.', '04' => 'เม.ย.',
            '05' => 'พ.ค.', '06' => 'มิ.ย.', '07' => 'ก.ค.', '08' => 'ส.ค.',
            '09' => 'ก.ย.', '10' => 'ต.ค.', '11' => 'พ.ย.', '12' => 'ธ.ค.'
        ];

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $chartData[now()->year . "-$month"] = 0;
        }

        foreach ($requestsByMonth as $record) {
            $chartData[$record->month_year] = $record->count;
        }

        $labels = [];
        $data = [];
        foreach ($chartData as $monthYear => $count) {
            [$year, $month] = explode('-', $monthYear);
            $labels[] = $monthNames[$month] . ' ' . substr($year, -2);
            $data[] = $count;
        }

        return view('dean.dashboard', [
            'totalRequests' => $totalRequests,
            'currentMonthRequests' => $currentMonthRequests,
            'chartLabels' => json_encode($labels),
            'chartData' => json_encode($data),
        ]);
    }
}
