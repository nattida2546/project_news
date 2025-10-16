<?php  

namespace App\Http\Controllers\Dean;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequestForm;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    /**
     * แสดงรายการคำร้องทั้งหมด + ฟอร์มค้นหา
     */
    public function index(Request $request)
    {
        $query = RequestForm::query();

        // 🔍 ฟิลเตอร์ตาม วัน / เดือน / ปี
        if ($request->filled('day')) {
            $query->whereDay('request_date', $request->day);
        }
        if ($request->filled('month')) {
            $query->whereMonth('request_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('request_date', $request->year);
        }

        $requests = $query->latest()->paginate(10);

        return view('dean.requests.index', [
            'requests'       => $requests,
            'selectedDay'    => $request->day ?? null,
            'selectedMonth'  => $request->month ?? null,
            'selectedYear'   => $request->year ?? date('Y'),
        ]);
    }

    /**
     * 📊 สรุปจำนวนคำร้องรายเดือน (ใช้ Chart.js)
     */
    public function summary()
    {
        $summary = RequestForm::select(
                DB::raw('COUNT(id) as count'),
                DB::raw("DATE_FORMAT(request_date, '%Y-%m') as month_year")
            )
            ->whereYear('request_date', date('Y'))
            ->groupBy('month_year')
            ->orderBy('month_year', 'ASC')
            ->get();

        $monthNames = [
            '01'=>'ม.ค.', '02'=>'ก.พ.', '03'=>'มี.ค.', '04'=>'เม.ย.', '05'=>'พ.ค.', '06'=>'มิ.ย.',
            '07'=>'ก.ค.', '08'=>'ส.ค.', '09'=>'ก.ย.', '10'=>'ต.ค.', '11'=>'พ.ย.', '12'=>'ธ.ค.'
        ];

        // เตรียมข้อมูลให้ครบ 12 เดือน
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = str_pad($i, 2, '0', STR_PAD_LEFT);
            $chartData[date('Y')."-$month"] = 0;
        }

        foreach ($summary as $record) {
            $chartData[$record->month_year] = $record->count;
        }

        $labels = [];
        $data = [];
        foreach ($chartData as $monthYear => $count) {
            [$year, $month] = explode('-', $monthYear);
            $labels[] = $monthNames[$month];
            $data[]   = $count;
        }

        return view('dean.requests.summary', [
            'chartLabels' => json_encode($labels, JSON_UNESCAPED_UNICODE),
            'chartData'   => json_encode($data, JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * 📖 แสดงรายละเอียดคำร้องเดี่ยว
     */
    public function show($id)
    {
        $requestForm = RequestForm::findOrFail($id);

        return view('dean.requests.show', [
            'requestForm' => $requestForm,
        ]);
    }
}
