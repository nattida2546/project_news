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
    private function mapDepartmentToCategory($department)
    {
        $map = [
            'ประชาสัมพันธ์' => 'ประชาสัมพันธ์',
            'งานวิจัย'       => 'งานวิจัย',
            'บริการวิชาการ' => 'บริการวิชาการ',
            'นวัตกรรม'       => 'นวัตกรรม',
            'กิจกรรม'        => 'กิจกรรม',
            'ทุนวิจัย'   => 'ทุนวิจัย',
        ];
        return $map[$department] ?? null;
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

    /** 📋 แสดงข่าวของพนักงาน */
    public function index(Request $request)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);

        if (!$category) abort(403, 'คุณไม่มีสิทธิ์เข้าถึงข่าว');

        $query = News::where('employee_id', $user->id)
                     ->where('category', $category)
                     ->latest();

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

    /** 💾 เพิ่มข่าว + ส่งเมล */
    public function store(Request $request)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if (!$category) abort(403, 'คุณไม่มีสิทธิ์เพิ่มข่าว');

        $categories = $this->getCategoryList();
        $subcategories = $categories[$category] ?? [];

        $rules = [
            'title' => 'required|string|max:255',
            'subcategory' => 'nullable|string|in:' . implode(',', $subcategories),
            'content' => 'required|string',
            'target_major' => 'nullable|array|max:2',
            'target_major.*' => 'in:วิศวกรรมคอมพิวเตอร์,วิศวกรรมไฟฟ้า',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,png|max:20480',
            'image' => 'nullable|image',
            'activity_images.*' => 'nullable|image',
        ];

        if (in_array($category, ['กิจกรรม', 'ทุนการศึกษา'])) {
            $rules['event_start_date'] = 'required|date';
            $rules['event_end_date'] = 'required|date|after_or_equal:event_start_date';
        }

        $request->validate($rules);

        $data = $request->except(['document_file', 'image', 'activity_images']);
        $data['employee_id'] = $user->id;
        $data['category'] = $category;

        // ✅ เก็บสาขาเป็น JSON
        $data['target_major'] = $request->filled('target_major')
            ? json_encode($request->target_major, JSON_UNESCAPED_UNICODE)
            : null;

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
                'description' => 'อัปโหลดโดยพนักงาน',
                'file_path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize() / 1024,
                'uploaded_by' => $user->id,
            ]);
        }

        // ✅ รูปกิจกรรมหลายรูป
        if ($request->hasFile('activity_images')) {
            $paths = [];
            foreach ($request->file('activity_images') as $file) {
                $paths[] = $file->store('news_activity_images', 'public');
            }
            $data['activity_images'] = $paths;
        }

        $news = News::create($data);

        // ✅ ส่งอีเมล (เฉพาะกิจกรรม / ทุน)
        if (in_array($category, ['กิจกรรม', 'ทุนการศึกษา'])) {
            $selectedMajors = (array) $request->input('target_major', []);

            // ✅ ถ้าไม่ได้เลือก ให้ส่งถึงทั้งสองสาขา
            if (empty($selectedMajors)) {
                $selectedMajors = ['วิศวกรรมคอมพิวเตอร์', 'วิศวกรรมไฟฟ้า'];
            }

            // ✅ ดึงนักศึกษาและอาจารย์ตามสาขา
            $students = Student::where('is_active', true)
                ->whereIn('major', $selectedMajors)
                ->get(['email', 'major']);

            $teachers = Teacher::where('is_active', true)
                ->whereIn('department', $selectedMajors)
                ->get(['email', 'department']);

            $recipients = collect()
                ->merge($students)
                ->merge($teachers)
                ->unique('email')
                ->filter();

            foreach ($recipients as $person) {
                try {
                    Mail::to($person->email)->send(new NewsMail(
                        $news->title,
                        strip_tags(Str::limit($news->content, 250)),
                        route('public.news.show', $news->id),
                        $person->major ?? $person->department // ✅ ส่งชื่อสาขาหรือภาควิชา
                    ));
                    sleep(2);
                } catch (\Throwable $e) {
                    \Log::error("❌ ส่งเมลไม่สำเร็จ: {$person->email} | " . $e->getMessage());
                }
            }
        }

        return redirect()->route('employee.news.index')
            ->with('success', 'เพิ่มข่าวสำเร็จ และส่งอีเมลแจ้งข่าวเรียบร้อย');
    }

    /** ✏️ แก้ไขข่าว */
    public function edit($id)
    {
        $user = Auth::user();
        $category = $this->mapDepartmentToCategory($user->department);
        if (!$category) abort(403, 'คุณไม่มีสิทธิ์แก้ไขข่าว');

        $news = News::where('employee_id', $user->id)
                    ->where('category', $category)
                    ->findOrFail($id);

        $categories = $this->getCategoryList();
        $subcategories = $categories[$category] ?? [];

        return view('employee.news.edit', compact('news', 'category', 'subcategories'));
    }

    /** 💾 อัปเดตข่าว */
    public function update(Request $request, $id)
    {
        // ... (เหมือนเดิม ไม่ต้องแก้ส่วนนี้)
    }

    /** 🗑️ ลบข่าว */
    public function destroy($id)
    {
        // ... (เหมือนเดิม)
    }
}
