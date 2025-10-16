<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Document;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\NewsMail;

class NewsController extends Controller
{
    /**
     * แปลงชื่อแผนกเป็นหมวดหมู่ข่าว
     */
    private function mapDepartmentToCategory($department)
    {
        $map = [
            'ประชาสัมพันธ์' => 'ประชาสัมพันธ์',
            'งานวิจัย'       => 'งานวิจัย',
            'บริการวิชาการ' => 'บริการวิชาการ',
            'นวัตกรรม'       => 'นวัตกรรม',
            'กิจกรรม'        => 'กิจกรรม',
            'ทุนการศึกษา'   => 'ทุนการศึกษา',
        ];
        return $map[$department] ?? null;
    }

    /**
     * รายการหมวดหมู่ย่อย
     */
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

    /** 📋 แสดงข่าวของพนักงาน (ค้นหาเฉพาะของตัวเอง) */
    public function index(Request $request)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);

        if (!$category) {
            abort(403, 'คุณไม่มีสิทธิ์เข้าถึงข่าว');
        }

        $query = News::where('employee_id', $user->id)
                     ->where('category', $category)
                     ->latest();

        // ✅ เพิ่มฟังก์ชันค้นหาเฉพาะของพนักงานเอง
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(10)->appends($request->query());

        return view('employee.news.index', compact('news', 'category'));
    }

    /** 🆕 หน้าเพิ่มข่าว */
    public function create()
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if (!$category) abort(403, 'คุณไม่มีสิทธิ์เพิ่มข่าว');

        $categories = $this->getCategoryList();
        $subcategories = $categories[$category] ?? [];
        $news = new News();

        return view('employee.news.create', compact('category', 'subcategories', 'news'));
    }

    /** 📂 แสดงข่าวตามหมวดหมู่ของพนักงาน */
    public function category(Request $request, $category)
    {
        $user = Auth::user();
        $allowedCategory = $this->mapDepartmentToCategory($user->department);

        if ($allowedCategory !== $category) {
            abort(403, 'คุณไม่มีสิทธิ์ดูข่าวหมวดหมู่นี้');
        }

        $query = News::where('category', $category)
            ->where('employee_id', $user->id)
            ->latest();

        // ✅ เพิ่มฟังก์ชันค้นหาในหมวดหมู่ของตัวเอง
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(10)->appends($request->query());
        $categories = $this->getCategoryList();

        return view('employee.news.category', compact('news', 'category', 'categories'));
    }

    /** 💾 เพิ่มข่าว + ส่งเมลทีละฉบับ */
    public function store(Request $request)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if (!$category) abort(403, 'คุณไม่มีสิทธิ์เพิ่มข่าว');

        $categories = $this->getCategoryList();
        $subcategories = $categories[$category] ?? [];

        $request->validate([
            'title' => 'required|string|max:255',
            'subcategory' => 'nullable|string|in:' . implode(',', $subcategories),
            'content' => 'required|string',
            'target_major' => 'nullable|array',
            'target_major.*' => 'string|max:255',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,png|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ]);

        $data = $request->except(['document_file', 'image', 'activity_images']);
        $data['employee_id'] = $user->id;
        $data['category'] = $category;

        $data['target_major'] = $request->filled('target_major')
            ? json_encode($request->target_major, JSON_UNESCAPED_UNICODE)
            : null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $path = $file->store('documents', 'public');
            $data['document_path'] = $path;

            Document::create([
                'title' => 'เอกสารประกอบข่าว: ' . $request->title,
                'description' => 'อัปโหลดโดยพนักงาน',
                'file_path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize() / 1024,
                'uploaded_by' => $user->id,
            ]);
        }

        if ($request->hasFile('activity_images')) {
            $paths = [];
            foreach ($request->file('activity_images') as $file) {
                $paths[] = $file->store('news_activity_images', 'public');
            }
            $data['activity_images'] = $paths;
        }

        $news = News::create($data);

        // ✅ ส่งเมลทีละฉบับ (กิจกรรม / ทุน)
        if (in_array($category, ['กิจกรรม', 'ทุนการศึกษา'])) {
            $selectedMajors = (array) $request->input('target_major', []);

            $studentsQuery = Student::where('is_active', true);
            $teachersQuery = Teacher::where('is_active', true);

            if (!empty($selectedMajors)) {
                $studentsQuery->whereIn('major', $selectedMajors);
                $teachersQuery->whereIn('department', $selectedMajors);
            }

            $students = $studentsQuery->get();
            $teachers = $teachersQuery->get();

            $recipients = collect()
                ->merge($students->pluck('email'))
                ->merge($teachers->pluck('email'))
                ->unique()
                ->filter();

            foreach ($recipients as $email) {
                try {
                    Mail::to($email)->send(new NewsMail(
                        $news->title,
                        strip_tags(Str::limit($news->content, 250)),
                        route('public.news.show', $news->id)
                    ));
                    sleep(2);
                } catch (\Throwable $e) {
                    \Log::error("❌ ส่งเมลไม่สำเร็จ: {$email} | " . $e->getMessage());
                    continue;
                }
            }
        }

        return redirect()->route('employee.news.index')
            ->with('success', 'เพิ่มข่าวสำเร็จ และส่งอีเมลแจ้งข่าวเรียบร้อย');
    }

    /** ✏️ แก้ไขข่าว */
    public function edit(News $news)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if ($news->category !== $category || $news->employee_id !== $user->id) {
            abort(403, 'คุณไม่มีสิทธิ์แก้ไขข่าวนี้');
        }

        $categories = $this->getCategoryList();
        $subcategories = $categories[$category] ?? [];

        return view('employee.news.edit', compact('news', 'category', 'subcategories'));
    }

    /** 🔁 อัปเดตข่าว */
    public function update(Request $request, News $news)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if ($news->category !== $category || $news->employee_id !== $user->id) {
            abort(403, 'คุณไม่มีสิทธิ์แก้ไขข่าวนี้');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'subcategory' => 'nullable|string',
            'content' => 'required|string',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ]);

        $data = $request->except(['document_file', 'image', 'activity_images']);

        if ($request->hasFile('image')) {
            if ($news->image) Storage::disk('public')->delete($news->image);
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        if ($request->hasFile('document_file')) {
            if ($news->document_path) Storage::disk('public')->delete($news->document_path);
            $file = $request->file('document_file');
            $path = $file->store('documents', 'public');
            $data['document_path'] = $path;
        }

        if ($request->hasFile('activity_images')) {
            if ($news->activity_images) {
                foreach ($news->activity_images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
            $paths = [];
            foreach ($request->file('activity_images') as $file) {
                $paths[] = $file->store('news_activity_images', 'public');
            }
            $data['activity_images'] = $paths;
        }

        $news->update($data);
        return redirect()->route('employee.news.index')->with('success', 'อัปเดตข่าวสำเร็จ');
    }

    /** ❌ ลบข่าว */
    public function destroy(News $news)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if ($news->category !== $category || $news->employee_id !== $user->id) {
            abort(403, 'คุณไม่มีสิทธิ์ลบข่าวนี้');
        }

        if ($news->image) Storage::disk('public')->delete($news->image);
        if ($news->document_path) Storage::disk('public')->delete($news->document_path);
        if ($news->activity_images) {
            foreach ($news->activity_images as $img) Storage::disk('public')->delete($img);
        }

        $news->delete();
        return redirect()->route('employee.news.index')->with('success', 'ลบข่าวสำเร็จ');
    }
}
