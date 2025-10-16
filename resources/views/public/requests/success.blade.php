@extends('layouts.public')

@section('content')
<div class="container py-5 text-center">
    <div class="alert alert-success shadow-sm p-4">
        <h2 class="fw-bold text-success mb-3">
            <i class="fas fa-check-circle"></i> ส่งคำร้องเรียบร้อยแล้ว
        </h2>
        <p class="mb-4">ระบบได้รับคำร้องของคุณแล้ว เราจะดำเนินการแจ้งให้รองคณบดีทราบ</p>
        <a href="{{ route('public.home') }}" class="btn btn-primary">
            <i class="fas fa-home"></i> กลับหน้าหลัก
        </a>
    </div>
</div>
@endsection