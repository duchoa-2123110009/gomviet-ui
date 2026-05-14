@extends('layout')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">📊 Thống kê Booking</h2>

    <canvas id="bookingChart" width="400" height="200"></canvas>

    <div class="mt-6 text-lg">
        💰 Tổng doanh thu: 
        <strong>{{ number_format($totalRevenue, 0, ',', '.') }} VND</strong>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    const bookingChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pending', 'Confirmed', 'Canceled', 'Completed'],
            datasets: [{
                label: 'Số lượng booking',
                data: [
                    {{ $data['pending'] }},
                    {{ $data['confirmed'] }},
                    {{ $data['canceled'] }},
                    {{ $data['completed'] }}
                ],
                backgroundColor: [
                    'rgba(255, 206, 86, 0.7)',   // vàng
                    'rgba(75, 192, 192, 0.7)',   // xanh lá
                    'rgba(255, 99, 132, 0.7)',   // đỏ
                    'rgba(54, 162, 235, 0.7)'    // xanh dương
                ],
                borderColor: [
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Biểu đồ số lượng booking theo trạng thái'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision:0
                    }
                }
            }
        }
    });
</script>
@endsection