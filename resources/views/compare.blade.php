@extends('layouts.master')

@section('title', 'So sánh chi tiêu')

@section('content')
    <h2>Biến động chi tiêu</h2>
    <canvas id="compareChart"
        style="width:100%; height:500px; background:#fff;padding:10px;border:1px solid #ddd;border-radius:8px;"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const raw = {!! json_encode($data) !!};
        const labels = Object.keys(raw).map(d => 'Tháng ' + d.split('-')[1]);
        const last = Object.values(raw).map(v => v.last);
        const current = Object.values(raw).map(v => v.current);

        const ctx = document.getElementById('compareChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Cùng kỳ', data: last, backgroundColor: 'rgba(100,149,237,0.6)' },
                    { label: 'Hiện tại', data: current, backgroundColor: 'rgba(144,238,144,0.6)' }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 5, callback: v => v + ' triệu' }
                    }
                }
            }
        });
    </script>
@endsection