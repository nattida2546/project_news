<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Document;
use App\Models\Student;
use App\Models\ScheduledEmail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsMail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsController extends Controller
{
    /** 📰 แสดงข่าวทั้งหมด */
    public function index()
    {
        $allNews = News::with('employee')->latest()->paginate(10);
        return view('admin.news.index', compact('allNews'));
    }

    /** 📂 แสดงข่าวตามหมวดหมู่ */
    public function category(Request $request, $category)
    {
        $categories = $this->getCategoryList();
        $query = News::where('category', $category)->with('employee');

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $news = $query->latest()->paginate(10);
        $news->appends($request->all());

        return view('admin.news.category', compact('news', 'category', 'categories'));
    }

    /** 📚 รายชื่อหมวดหมู่ข่าว */
    private function getCategoryList()
    {
        return [
            'ประชาสัมพันธ์' => ['ข่าวทุนวิจัย', 'ประชุมวิชาการ', 'รางวัลที่ได้รับ'],
            'งานวิจัย' => ['โครงการวิจัยที่ได้รับทุน', 'ผลงานวิจัย'],
            'บริการวิชาการ' => ['อบรมเชิงปฏิบัติการ', 'บริการให้คำปรึกษา'],
            'นวัตกรรม' => ['ผลงานนวัตกรรม', 'ภาคอุตสาหกรรม'],
            'กิจกรรม' => ['กิจกรรมนักศึกษา', 'กิจกรรมบุคลากร'],
            'ทุนการศึกษา' => ['ทุนวิจัย', 'ทุนการศึกษา'],
        ];
    }

    /** 🆕 หน้าเพิ่มข่าวใหม่ */
    public function create(Request $request)
    {
        $categories = $this->getCategoryList();
        $selectedCategory = $request->get('category');
        $news = new News();
        return view('admin.news.create', compact('categories', 'selectedCategory', 'news'));
    }

    /** 💾 เพิ่มข่าวใหม่ + ส่งเมล + ตั้งเวลาแจ้งเตือนก่อนหมดเขต */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'content' => 'required|string',
            'fund_deadline' => 'nullable|date',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ]);

        $data = $request->except(['document_file', 'image', 'activity_images']);
        $data['employee_id'] = Auth::id() ?? 1;

        // ✅ รูปภาพหลัก
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        // ✅ เอกสารแนบ
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $path = $file->store('documents', 'public');
            $data['document_path'] = $path;

            Document::create([
                'title' => 'เอกสารประกอบข่าว: ' . $request->title,
                'description' => 'แนบมาพร้อมข่าวนี้',
                'file_path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize() / 1024,
                'uploaded_by' => Auth::id() ?? 1,
            ]);
        }

        // ✅ รูปกิจกรรม
        if ($request->hasFile('activity_images')) {
            $paths = [];
            foreach ($request->file('activity_images') as $img) {
                $paths[] = $img->store('news_activity_images', 'public');
            }
            $data['activity_images'] = $paths;
        }

        // ✅ บันทึกข่าว
        $news = News::create($data);

        // ✅ ส่งเมลทันที (กิจกรรม / ทุน)
        if (in_array($news->category, ['กิจกรรม', 'ทุนวิจัย', 'ทุนการศึกษา'])) {
            $students = Student::where('is_active', true)->get();

            foreach ($students as $student) {
                try {
                    Mail::to($student->email)->send(new NewsMail(
                        $news->title,
                        strip_tags(Str::limit($news->content, 250)),
                        route('public.news.show', $news->id)
                    ));

                    sleep(2); // ส่งเว้นระยะ 2 วินาทีต่อ 1 ฉบับ
                } catch (\Throwable $e) {
                    \Log::error("❌ ส่งเมลไม่สำเร็จ: {$student->email} | " . $e->getMessage());
                    continue;
                }
            }
        }

        // ✅ ตั้งเวลาแจ้งเตือนก่อนหมดเขต 1 วัน
        if (in_array($news->category, ['ทุนวิจัย', 'ทุนการศึกษา']) && $request->filled('fund_deadline')) {
            $deadline = Carbon::parse($request->fund_deadline);
            $notifyDate = $deadline->copy()->subDay();

            if ($notifyDate->isFuture()) {
                ScheduledEmail::create([
                    'news_id' => $news->id,
                    'send_at' => $notifyDate,
                    'subject' => '📢 เตือนใกล้หมดเขตทุน: ' . $news->title,
                    'content' => "ทุน \"{$news->title}\" จะหมดเขตในวันที่ " . 
                                 $deadline->format('d/m/Y') . "\nคลิกดูรายละเอียดเพิ่มเติม: " . 
                                 route('public.news.show', $news->id),
                ]);
            }
        }

        return redirect()->route('admin.news.category', $request->category)
            ->with('success', 'เพิ่มข่าวสำเร็จ และตั้งเวลาแจ้งเตือนก่อนหมดเขตแล้ว');
    }

    /** ✏️ แก้ไขข่าว */
    public function edit(News $news)
    {
        $categories = $this->getCategoryList();
        $category = $news->category;
        $subcategories = $categories[$category] ?? [];
        return view('admin.news.edit', compact('news', 'categories', 'category', 'subcategories'));
    }

    /** 🔁 อัปเดตข่าว */
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'content' => 'required|string',
            'fund_deadline' => 'nullable|date',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ]);

        $data = $request->except(['document_file', 'image', 'activity_images']);
        if ($request->hasFile('image')) {
            if ($news->image) Storage::disk('public')->delete($news->image);
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.category', $news->category)
            ->with('success', 'อัปเดตข่าวสำเร็จ');
    }

    /** ❌ ลบข่าว */
    public function destroy(News $news)
    {
        if ($news->image) Storage::disk('public')->delete($news->image);
        if ($news->document_path) Storage::disk('public')->delete($news->document_path);
        if ($news->activity_images) {
            foreach ($news->activity_images as $img) Storage::disk('public')->delete($img);
        }

        $category = $news->category;
        $news->delete();

        return redirect()->route('admin.news.category', $category)
            ->with('success', 'ลบข่าวสำเร็จ');
    }
}
