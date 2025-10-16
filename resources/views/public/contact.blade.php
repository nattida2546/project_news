@extends('layouts.public')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold">ติดต่อเรา</h1>
    </div>
    <div class="row g-5 justify-content-center">
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3">ข้อมูลการติดต่อ</h5>
            <div class="d-flex mb-3">
                <i class="fas fa-map-marker-alt fa-fw mt-1 me-3 text-primary"></i>
                <div>
                    <strong>ที่อยู่:</strong><br>
                    59 หมู่ 1 ตำบลเชียงเครือ อำเภอเมืองสกลนคร สกลนคร 47000
                </div>
            </div>
            <div class="d-flex mb-3">
                <i class="fas fa-phone fa-fw mt-1 me-3 text-primary"></i>
                <div>
                    <strong>โทรศัพท์:</strong><br>
                    042 725 042
                </div>
            </div>
            <div class="d-flex mb-3">
                <i class="fas fa-envelope fa-fw mt-1 me-3 text-primary"></i>
                <div>
                    <strong>อีเมล:</strong><br>
                    prku-csc@ku.th
                </div>
            </div>
            
            {{-- Map Placeholder --}}
            <div class="mt-4">
                <iframe src="http://www.map.ku.ac.th/sakon/" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
