@extends('layouts.dean')

@section('content')
<div class="container-fluid">

    <div class="row g-4 mb-4">
        <!-- การ์ด: คำร้องทั้งหมด -->
        <div class="col-md-6">
            <a href="{{ route('dean.requests.index') }}" class="text-decoration-none">
                <div class="card shadow-sm text-white bg-primary h-100">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">คำร้องทั้งหมด</h5>
                        <p class="fs-1 fw-bold">{{ $totalRequests }}</p>
                        <span class="small text-white-50">คลิกเพื่อดูรายละเอียดทั้งหมด</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- การ์ด: คำร้องเดือนนี้ -->
        <div class="col-md-6">
            <a href="{{ route('dean.requests.index', ['month' => now()->month, 'year' => now()->year]) }}" class="text-decoration-none">
                <div class="card shadow-sm text-white bg-success h-100">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">คำร้องเดือนนี้</h5>
                        <p class="fs-1 fw-bold">{{ $currentMonthRequests }}</p>
                        <span class="small text-white-50">คลิกเพื่อดูคำร้องของเดือนนี้</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- กราฟ -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">📅 สรุปจำนวนคำร้องรายเดือน ({{ now()->year }})</div>
        <div class="card-body text-center">
            <div class="d-flex justify-content-center">
                <canvas id="requestsChart" style="width:750px; height:400px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('requestsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'จำนวนคำร้อง',
                data: {!! $chartData !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
});
</script>
@endpush
