@extends('layouts.employee')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">รายงานภาพรวม</h3>

    <div class="row g-4">
        {{-- จำนวนข่าว --}}
        <div class="col-md-6">
            <div class="card text-white bg-primary shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">ข่าวทั้งหมด</h5>
                        <p class="card-text fs-1 fw-bold">{{ $newsCount }}</p>
                    </div>
                    <i class="fas fa-newspaper fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        {{-- ยอดเข้าชมวันนี้ --}}
        <div class="col-md-6">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">ยอดเข้าชม (วันนี้)</h5>
                        <p class="card-text fs-1 fw-bold">{{ $todayViews }}</p>
                    </div>
                    <i class="fas fa-eye fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- กราฟ --}}
    <div class="row mt-5 justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">สรุปจำนวนข่าวรายเดือน (ปี {{ date('Y') }})</div>
                <div class="card-body">
                    <canvas id="newsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('newsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'จำนวนข่าว',
                data: {!! $chartData !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
});
</script>
@endpush
