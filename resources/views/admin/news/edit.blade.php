@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-warning text-dark rounded">
        <h4 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขข่าว</h4>
        <a href="{{ route('admin.news.index') }}" class="btn btn-light">ย้อนกลับ</a>
    </div>

    {{-- แจ้งเตือน error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ฟอร์มแก้ไขข่าว --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <!-- หมวดหมู่หลัก (อ่านอย่างเดียว) -->
                <div class="mb-3">
                    <label class="form-label fw-bold">หมวดหมู่ข่าวของคุณ</label>
                    <input type="text" class="form-control" value="{{ $category }}" disabled>
                    <input type="hidden" name="category" value="{{ $category }}">
                </div>

                <!-- หัวข้อข่าว -->
                <div class="mb-3">
                    <label class="form-label fw-bold">หัวข้อข่าว <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required>
                </div>

                <!-- หมวดหมู่ย่อย -->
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

                <!-- รายละเอียด -->
                <div class="mb-3">
                    <label class="form-label fw-bold">รายละเอียดข่าว <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="6" required>{{ old('content', $news->content) }}</textarea>
                </div>

                <!-- วันที่กิจกรรม -->
                {{-- <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">วันที่เริ่มกิจกรรม</label>
                        <input type="date" name="event_start_date" class="form-control" value="{{ old('event_start_date', $news->event_start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">วันที่สิ้นสุดกิจกรรม</label>
                        <input type="date" name="event_end_date" class="form-control" value="{{ old('event_end_date', $news->event_end_date?->format('Y-m-d')) }}">
                    </div>
                </div> --}}

                <!-- อัพโหลดรูป -->
                <div class="mb-3">
                    <label class="form-label fw-bold">รูปภาพหลัก</label>
                    @if($news->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$news->image) }}" class="img-fluid rounded" style="max-height:150px;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <!-- ไฟล์แนบ -->
                <div class="mb-3">
                    <label class="form-label fw-bold">ไฟล์เอกสารแนบ</label>
                    @if($news->document_path)
                        <p>
                            <a href="{{ asset('storage/'.$news->document_path) }}" target="_blank">📄 เอกสารเดิม</a>
                        </p>
                    @endif
                    <input type="file" name="document_path" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                </div>

                <!-- อัลบั้มรูป -->
                <div class="mb-3">
                    <label class="form-label fw-bold">อัลบั้มภาพกิจกรรม</label>
                    <input type="file" name="activity_images[]" class="form-control" accept="image/*" multiple>
                </div>

                <!-- ปุ่ม -->
                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-save me-1"></i> อัปเดตข่าว
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
