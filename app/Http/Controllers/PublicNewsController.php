<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Banner;
use App\Models\Employee;

class PublicNewsController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)
            ->where(function ($query) {
                $query->whereDate('start_date', '<=', now())->orWhereNull('start_date');
            })
            ->where(function ($query) {
                $query->whereDate('end_date', '>=', now())->orWhereNull('end_date');
            })
            ->latest()->get();

        $categoriesToShow = ['ประชาสัมพันธ์', 'งานวิจัย', 'บริการวิชาการ', 'นวัตกรรม', 'กิจกรรม', 'ทุนวิจัย'];
        $newsByCategory = [];
        foreach ($categoriesToShow as $category) {
            $newsByCategory[$category] = News::where('category', $category)->latest()->take(3)->get();
        }

        return view('public.news.index', compact('newsByCategory', 'banners'));
    }

    public function show(News $news)
    {
        // ✅ ป้องกันการนับซ้ำใน session เดียวกัน
        $sessionKey = 'viewed_news_' . $news->id;

        if (!session()->has($sessionKey)) {
            // ✅ เพิ่มยอดเข้าชม 1 ครั้ง
            $news->increment('views');
            session([$sessionKey => true]);
        }

        // ✅ ข่าวอื่น ๆ ที่แสดงเพิ่มเติม
        $featuredNews = News::where('id', '!=', $news->id)->latest()->take(3)->get();
        $announcementNews = News::where('category', 'ประชาสัมพันธ์')
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get();

        $dean = Employee::where('role', 'dean')->first();

        return view('public.news.show', compact('news', 'featuredNews', 'announcementNews', 'dean'));
    }

    public function showCategory(Request $request, $category)
    {
        $query = News::with('employee')->where('category', $category);

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->input('search')}%");
        }

        $allNews = $query->latest()->paginate(9)->appends($request->all());
        $featuredNews = News::latest()->take(3)->get();
        $announcementNews = News::where('category', 'ประชาสัมพันธ์')->latest()->take(3)->get();

        return view('public.news.category', compact('allNews', 'category', 'featuredNews', 'announcementNews'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('q');
        $results = News::with('employee')
            ->where('title', 'like', "%{$searchTerm}%")
            ->orWhere('content', 'like', "%{$searchTerm}%")
            ->latest()
            ->paginate(9)
            ->appends($request->all());

        return view('public.search_results', compact('results', 'searchTerm'));
    }

    public function calendar()
    {
        $news = News::where('category', 'กิจกรรม')
            ->whereNotNull('event_start_date')
            ->orderBy('event_start_date', 'desc')
            ->get();

        $eventDates = $news->pluck('event_start_date')->map(function ($date) {
            return $date->format('Y-m-d');
        })->unique()->values()->all();

        return view('public.calendar', compact('news', 'eventDates'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function requestSuccess()
    {
        return view('public.requests.success');
    }

    // 🗂️ ✅ ฟังก์ชันใหม่ — คลังข่าวทั้งหมด
    public function archive(Request $request)
    {
        $query = News::query()->with('employee');

        // 🔍 ฟิลเตอร์วัน / เดือน / ปี
        if ($request->filled('day')) {
            $query->whereDay('created_at', $request->day);
        }
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // 🔎 ค้นหาชื่อข่าว
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 🔖 หมวดหมู่
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $news = $query->latest()->paginate(9)->withQueryString();

        // ดึงหมวดหมู่ทั้งหมด
        $categories = News::select('category')->distinct()->pluck('category');

        return view('public.news.archive', [
            'news' => $news,
            'categories' => $categories,
            'selectedCategory' => $request->category ?? '',
            'selectedDay' => $request->day ?? '',
            'selectedMonth' => $request->month ?? '',
            'selectedYear' => $request->year ?? '',
            'search' => $request->search ?? '',
        ]);
    }
}
