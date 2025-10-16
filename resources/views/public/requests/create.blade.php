@extends('layouts.public')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-center">ส่งคำร้อง/คำแนะนำ</h2>

    <div class="row">
        <!-- ✅ กล่องข้อมูลรองคณบดี (ซ้าย) -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3" style="background-color: #fdf0f0;">
                @if($dean && $dean->profile_image)
                    <img src="{{ asset('storage/' . $dean->profile_image) }}" 
                        alt="Dean" 
                        class="rounded-circle mx-auto mb-3" 
                        style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <img src="https://placehold.co/120x120/FFC0CB/650000?text=Dean" 
                        alt="Dean" 
                        class="rounded-circle mx-auto mb-3" 
                        style="width: 120px; height: 120px; object-fit: cover;">
                @endif

                <h5 class="fw-bold mb-1">
                    {{ $dean->firstname ?? 'ไม่พบชื่อ' }} {{ $dean->lastname ?? '' }}
                </h5>
                <p class="mb-0 text-muted">{{ $dean->position ?? 'รองคณบดี' }}</p>
                <p class="mb-0 text-muted">
                    {{ $dean->department ?? 'คณะวิทยาศาสตร์และวิศวกรรมศาสตร์ มหาวิทยาลัยเกษตรศาสตร์' }}
                </p>
            </div>
        </div>

        <!-- ✅ ฟอร์มส่งคำร้อง (ขวา) -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('public.request.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="dean_id" value="{{ $dean->id }}">

                        <div class="mb-3">
                            <label class="form-label">หัวข้อคำร้อง</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">รายละเอียด</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">อีเมลผู้ส่ง</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">บันทึกคำร้อง</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
