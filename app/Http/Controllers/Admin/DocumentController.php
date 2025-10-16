<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /** 📋 แสดงรายการเอกสารทั้งหมด + ค้นหา + ฟิลเตอร์ */
    public function index(Request $request)
    {
        $query = Document::query()->with('uploader');
        

        // 🔍 ค้นหาด้วยคำค้น (ชื่อเอกสาร / คำอธิบาย / ชื่อไฟล์)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('original_filename', 'like', "%{$search}%");
            });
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

        // ✅ เรียงลำดับจากใหม่สุด
        $documents = $query->latest()->paginate(10)->appends($request->query());

        return view('admin.documents.index', [
            'documents'     => $documents,
            'search'        => $request->search ?? '',
            'selectedDay'   => $request->day ?? '',
            'selectedMonth' => $request->month ?? '',
            'selectedYear'  => $request->year ?? '',
        ]);
    }

    /** 🆕 หน้าอัปโหลดเอกสาร */
    public function create()
    {
        return view('admin.documents.create');
    }

    /** 💾 บันทึกเอกสารใหม่ */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'document_file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,png|max:20480',
        ]);

        $file = $request->file('document_file');
        $path = $file->store('documents', 'public');

        Document::create([
            'title'             => $request->title,
            'description'       => $request->description,
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_type'         => $file->getClientMimeType(),
            'file_size'         => $file->getSize() / 1024,
            'uploaded_by'       => auth()->id(),
        ]);

        return redirect()->route('admin.documents.index')
            ->with('success', 'อัปโหลดเอกสารสำเร็จ');
    }

    /** 📥 ดาวน์โหลดไฟล์ */
    public function download(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download(
                $document->file_path,
                $document->original_filename
            );
        }

        return redirect()->back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
    }

    /** ❌ ลบเอกสาร */
    public function destroy(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'ลบเอกสารสำเร็จ');
    }
}
