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

    private function getCategoryList()
    {
        return [
            'ประชาสัมพันธ์' => ['ข่าวทุนวิจัย', 'ประชุมวิชาการ', 'รางวัลที่ได้รับ'],
            'งานวิจัย' => ['โครงการวิจัยที่ได้รับทุน', 'ผลงานวิจัย'],
            'บริการวิชาการ' => ['อบรมเชิงปฏิบัติการ', 'บริการให้คำปรึกษา'],
            'นวัตกรรม' => ['ผลงานนวัตกรรม', 'ภาคอุตสาหกรรม'],
            'กิจกรรม' => ['กิจกรรมนักศึกษา', 'กิจกรรมบุคลากร'],
            'ทุนวิจัย' => ['ทุนวิจัย'],
        ];
    }

    /** 🆕 หน้าเพิ่มข่าวใหม่ */
    public function create(Request $request)
    {
        $categories = $this->getCategoryList();
        $selectedCategory = $request->get('category');
        $news = new News();
        $majors = ['วิศวกรรมคอมพิวเตอร์', 'วิศวกรรมไฟฟ้า'];
        return view('admin.news.create', compact('categories', 'selectedCategory', 'news', 'majors'));
    }

    /** 💾 เพิ่มข่าวใหม่ + ส่งเมลทีละฉบับ + ตั้งเวลาแจ้งเตือนก่อนหมดเขต */
    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'content' => 'required|string',
            'target_major' => 'nullable|array|max:2',
            'target_major.*' => 'in:วิศวกรรมคอมพิวเตอร์,วิศวกรรมไฟฟ้า',
            'fund_deadline' => 'nullable|date',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ];

        if (in_array($request->category, ['กิจกรรม', 'ทุนการศึกษา'])) {
            $rules['event_start_date'] = 'required|date';
            $rules['event_end_date'] = 'required|date|after_or_equal:event_start_date';
        }

        $request->validate($rules);

        $data = $request->except(['document_file', 'image', 'activity_images']);
        $data['employee_id'] = Auth::id() ?? 1;

        // ✅ เก็บสาขาเป็น JSON
        $data['target_major'] = $request->filled('target_major')
            ? json_encode($request->target_major, JSON_UNESCAPED_UNICODE)
            : json_encode(['วิศวกรรมคอมพิวเตอร์', 'วิศวกรรมไฟฟ้า'], JSON_UNESCAPED_UNICODE); 

        // ✅ รูปหลัก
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

        // ✅ อัปโหลดภาพกิจกรรม
        if ($request->hasFile('activity_images')) {
            $paths = [];
            foreach ($request->file('activity_images') as $img) {
                $paths[] = $img->store('news_activity_images', 'public');
            }
            $data['activity_images'] = $paths;
        }

        // ✅ บันทึกข่าว
        $news = News::create($data);

        // ✅ ส่งเมลทีละฉบับ (กิจกรรม / ทุน)
        if (in_array($news->category, ['กิจกรรม', 'ทุนวิจัย'])) {

            $targetMajors = json_decode($news->target_major, true) ?? ['วิศวกรรมคอมพิวเตอร์', 'วิศวกรรมไฟฟ้า'];

            $students = Student::where('is_active', true)
                ->whereIn('major', $targetMajors)
                ->get(['email', 'major']);

            foreach ($students as $student) {
                try {
                    Mail::to($student->email)->send(new NewsMail(
                        $news->title,
                        strip_tags(Str::limit($news->content, 250)),
                        route('public.news.show', $news->id),
                        $student->major
                    ));
                    sleep(2);
                } catch (\Throwable $e) {
                    \Log::error("❌ ส่งเมลไม่สำเร็จ: {$student->email} | " . $e->getMessage());
                    continue;
                }
            }
        }

        // ✅ ตั้งเวลาแจ้งเตือนก่อนหมดเขต 1 วัน
        if (in_array($news->category, ['ทุนวิจัย']) && $request->filled('fund_deadline')) {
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

        if (in_array($news->category, ['กิจกรรม']) && $request->filled('fund_deadline')) {
            $deadline = Carbon::parse($request->fund_deadline);
            $notifyDate = $deadline->copy()->subDay();

            if ($notifyDate->isFuture()) {
                ScheduledEmail::create([
                    'news_id' => $news->id,
                    'send_at' => $notifyDate,
                    'subject' => '📢 เตือนใกล้หมดเขตกิจกรรม: ' . $news->title,
                    'content' => "กิจกรรม \"{$news->title}\" จะหมดเขตในวันที่ " .
                        $deadline->format('d/m/Y') . "\nคลิกดูรายละเอียดเพิ่มเติม: " .
                        route('public.news.show', $news->id),
                ]);
            }
        }

        return redirect()->route('admin.news.category', $request->category)
            ->with('success', 'เพิ่มข่าวสำเร็จ และส่งอีเมลตามสาขาที่เลือกเรียบร้อยแล้ว');
    }

    /** ✏️ แก้ไขข่าว */
    public function edit(News $news)
    {
        $categories = $this->getCategoryList();
        $category = $news->category;
        $subcategories = $categories[$category] ?? [];
        $majors = ['วิศวกรรมคอมพิวเตอร์', 'วิศวกรรมไฟฟ้า'];
        return view('admin.news.edit', compact('news', 'categories', 'category', 'subcategories', 'majors'));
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
