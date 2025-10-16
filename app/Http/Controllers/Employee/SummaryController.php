<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SummaryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 🧭 ดึงหมวดข่าวตามแผนกพนักงาน
        $category = match ($user->department) {
            'ประชาสัมพันธ์' => 'ประชาสัมพันธ์',
            'งานวิจัย' => 'งานวิจัย',
            'บริการวิชาการ' => 'บริการวิชาการ',
            'นวัตกรรม' => 'นวัตกรรม',
            'กิจกรรม' => 'กิจกรรม',
            'ทุนการศึกษา' => 'ทุนการศึกษา',
            default => null,
        };

        if (!$category) {
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงข่าวในระบบ');
        }

        // 📅 เดือนและปี
        $months = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม',
            4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน',
            7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน',
            10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม',
        ];
        $years = range(Carbon::now()->year - 5, Carbon::now()->year + 1);

        $selectedMonth = $request->get('month', Carbon::now()->month);
        $selectedYear = $request->get('year', Carbon::now()->year);
        $search = $request->get('search');

        // 🔍 คิวรีเฉพาะข่าวของพนักงานคนนั้น
        $query = News::with('employee')
            ->where('employee_id', $user->id)
            ->where('category', $category)
            ->whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth);

        if (!empty($search)) {
            $query->where('title', 'like', "%{$search}%");
        }

        $news = $query->latest()->paginate(10)->appends($request->query());

        return view('employee.summary.index', [
            'news' => $news,
            'months' => $months,
            'years' => $years,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'category' => $category,
            'search' => $search,
        ]);
    }
}
