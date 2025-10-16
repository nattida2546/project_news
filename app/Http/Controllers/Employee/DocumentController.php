<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /** 📂 แสดงรายการเอกสารของพนักงาน */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // ✅ ดึงข่าวที่พนักงานสร้างและมีเอกสารแนบ
        $query = News::query()
            ->where('employee_id', $userId)
            ->whereNotNull('document_path');

        // 🔎 ค้นหาตามชื่อข่าว (case-insensitive)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%");
        }

        // 📅 ฟิลเตอร์วัน / เดือน / ปี
        if ($request->filled('day')) {
            $query->whereDay('created_at', $request->day);
        }
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // ✅ จัดเรียงจากใหม่สุด
        $documents = $query
            ->select(['id', 'title', 'document_path', 'created_at'])
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('employee.documents.index', [
            'documents'     => $documents,
            'selectedDay'   => $request->day ?? '',
            'selectedMonth' => $request->month ?? '',
            'selectedYear'  => $request->year ?? '',
            'search'        => $request->search ?? '',
        ]);
    }

    /** 📥 ดาวน์โหลดเอกสาร */
    public function download($id)
    {
        $news = News::where('id', $id)
            ->where('employee_id', Auth::id())
            ->firstOrFail();

        if (!$news->document_path || !Storage::disk('public')->exists($news->document_path)) {
            return redirect()->back()->with('error', 'ไม่พบไฟล์แนบของข่าวนี้');
        }

        $filename = basename($news->document_path);
        return Storage::disk('public')->download($news->document_path, $filename);
    }
}
