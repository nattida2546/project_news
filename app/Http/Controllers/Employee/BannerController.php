<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * แสดงรายการแบนเนอร์ของพนักงาน
     */
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('employee.banners.index', compact('banners'));
    }

    /**
     * หน้าเพิ่มแบนเนอร์ใหม่
     */
    public function create()
    {
        return view('employee.banners.create');
    }

    /**
     * บันทึกข้อมูลแบนเนอร์
     */
    public function store(Request $request)
    {
        $request->validate([
            'image_path.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($request->hasFile('image_path')) {
            foreach ($request->file('image_path') as $file) {
                $path = $file->store('banners', 'public');
                Banner::create([
                    'image_path' => $path,
                    'alt_text'   => $request->alt_text,
                    'link_url'   => $request->link_url,
                    'start_date' => $request->start_date,
                    'end_date'   => $request->end_date,
                    'is_active'  => $request->has('is_active'),
                ]);
            }
        }

        return redirect()->route('employee.banners.index')->with('success', 'เพิ่มแบนเนอร์สำเร็จ');
    }

    /**
     * หน้าแก้ไขแบนเนอร์
     */
    public function edit(Banner $banner)
    {
        return view('employee.banners.edit', compact('banner'));
    }

    /**
     * อัปเดตแบนเนอร์
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        $data = $request->except('image_path');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image_path')) {
            // ลบรูปเดิมก่อน
            Storage::disk('public')->delete($banner->image_path);
            $data['image_path'] = $request->file('image_path')->store('banners', 'public');
        }

        $banner->update($data);
        return redirect()->route('employee.banners.index')->with('success', 'อัปเดตแบนเนอร์สำเร็จ');
    }

    /**
     * ลบแบนเนอร์
     */
    public function destroy(Banner $banner)
    {
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }

        $banner->delete();
        return redirect()->route('employee.banners.index')->with('success', 'ลบแบนเนอร์สำเร็จ');
    }
}
