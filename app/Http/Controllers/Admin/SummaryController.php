<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class SummaryController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('employee');

        // 📌 ค้นหาชื่อข่าว
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 📌 ค้นหาหมวดหมู่
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 📆 ค้นหาตามเดือน / ปี
        $selectedMonth = $request->month ?? date('m');
        $selectedYear  = $request->year ?? date('Y');

        $query->whereMonth('created_at', $selectedMonth)
              ->whereYear('created_at', $selectedYear);

        // 📊 ดึงข่าวทั้งหมด
        $news = $query->orderBy('created_at', 'desc')->paginate(10);
        $news->appends($request->all());

        // 📅 รายชื่อเดือน
        $months = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม',
            4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน',
            7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน',
            10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม',
        ];

        // 🗓️ ปี (ย้อนหลัง 5 ปี)
        $years = range(date('Y'), date('Y') - 5);

        // 🏷️ เพิ่มหมวด “ทุนการศึกษา” และ “ทุนวิจัย”
        $categories = [
            'ประชาสัมพันธ์',
            'งานวิจัย',
            'บริการวิชาการ',
            'นวัตกรรม',
            'กิจกรรม',
            'ทุนวิจัย',
            'ทุนการศึกษา',
        ];

        return view('admin.summary.index', [
            'news' => $news,
            'months' => $months,
            'years' => $years,
            'selectedMonth' => (int) $selectedMonth,
            'selectedYear' => (int) $selectedYear,
            'search' => $request->search,
            'categories' => $categories,
            'selectedCategory' => $request->category,
        ]);
    }
}
