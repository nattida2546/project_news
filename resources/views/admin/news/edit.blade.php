@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-warning text-dark rounded">
        <h4 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขข่าว</h4>
        <a href="{{ route('admin.news.index') }}" class="btn btn-light">ย้อนกลับ</a>
    </div>

    {{-- 🔔 แจ้งเตือน error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 📰 ฟอร์มแก้ไขข่าว --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                {{-- 🏷️ หมวดหมู่ --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หมวดหมู่หลัก</label>
                    <input type="text" class="form-control" value="{{ $category }}" disabled>
                    <input type="hidden" name="category" value="{{ $category }}">
                </div>

                {{-- 📰 หัวข้อข่าว --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หัวข้อข่าว <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control"
                        value="{{ old('title', $news->title) }}" required>
                </div>

                {{-- 🏷️ หมวดย่อย --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">หมวดหมู่ย่อย</label>
                    <select name="subcategory" class="form-select">
                        <option value="">-- เลือกหมวดหมู่ย่อย --</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub }}" {{ old('subcategory', $news->subcategory) == $sub ? 'selected' : '' }}>
                                {{ $sub }}
                            </option>
                        @endforeach
                    </select>
                </div>

               {{-- 🎯 เลือกสาขาที่ต้องการส่งข่าวถึง --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">เลือกสาขาที่ต้องการส่งข่าวถึง (ถ้ามี)</label>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="target_major[]" 
                               value="วิศวกรรมคอมพิวเตอร์"
                               id="major_com"
                               {{ in_array('วิศวกรรมคอมพิวเตอร์', old('target_major', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="major_com">วิศวกรรมคอมพิวเตอร์</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="target_major[]" 
                               value="วิศวกรรมไฟฟ้า"
                               id="major_elec"
                               {{ in_array('วิศวกรรมไฟฟ้า', old('target_major', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="major_elec">วิศวกรรมไฟฟ้า</label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        * ถ้าไม่เลือก ระบบจะส่งถึงทุกสาขาโดยอัตโนมัติ
                    </small>
                </div>

                {{-- 📅 วันที่เริ่มต้น / สิ้นสุดกิจกรรม --}}
                <div id="event_dates_container"
                     class="row mb-3"
                     style="{{ in_array($news->category, ['กิจกรรม', 'ทุนการศึกษา']) ? '' : 'display:none;' }}">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">วันที่เริ่มกิจกรรม / ทุน</label>
                        <input type="date" name="event_start_date" class="form-control"
                            value="{{ old('event_start_date', optional($news->event_start_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">วันที่สิ้นสุดกิจกรรม / ทุน</label>
                        <input type="date" name="event_end_date" class="form-control"
                            value="{{ old('event_end_date', optional($news->event_end_date)->format('Y-m-d')) }}">
                    </div>
                </div>

                {{-- ✍️ รายละเอียด --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">รายละเอียดข่าว <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="6" required>{{ old('content', $news->content) }}</textarea>
                </div>

                {{-- 🖼️ รูปภาพหลัก --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">รูปภาพหลัก</label>
                    @if($news->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$news->image) }}" class="img-fluid rounded shadow-sm" style="max-height:150px;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                {{-- 📄 ไฟล์แนบ --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">ไฟล์เอกสารแนบ</label>
                    @if($news->document_path)
                        <p>
                            <a href="{{ asset('storage/'.$news->document_path) }}" target="_blank" class="text-primary">
                                <i class="fas fa-file-alt me-1"></i> ดูเอกสารเดิม
                            </a>
                        </p>
                    @endif
                    <input type="file" name="document_file" class="form-control"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                </div>

                {{-- 🖼️ อัลบั้มภาพกิจกรรม --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">อัลบั้มภาพกิจกรรม (ถ้ามี)</label>
                    <input type="file" name="activity_images[]" class="form-control" accept="image/*" multiple>
                    @if(!empty($news->activity_images))
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            @foreach($news->activity_images as $img)
                                <img src="{{ asset('storage/'.$img) }}" class="img-thumbnail shadow-sm" style="height:80px;">
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- 💾 ปุ่มบันทึก --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-save me-1"></i> อัปเดตข่าว
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ JS: แสดงช่องวันที่เฉพาะกิจกรรม / ทุน --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const category = "{{ $news->category }}";
    const dateContainer = document.getElementById('event_dates_container');
    if (category === 'กิจกรรม' || category === 'ทุนการศึกษา') {
        dateContainer.style.display = 'flex';
    } else {
        dateContainer.style.display = 'none';
    }
});
</script>
@endsection
