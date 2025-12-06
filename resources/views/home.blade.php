@extends('layouts.master')

@section('title', 'Tổng quan tài chính')

@section('content')

    <style>
        .home-grid {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .col-chart {
            flex: 6;
            min-width: 0;
        }

        .col-list {
            flex: 2;
            min-width: 0;
            padding: 50x !important;
        }

        .card-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(176, 196, 222, 0.3);
            margin-bottom: 20px;
            overflow: hidden;
            /* Ẩn nội dung tràn nếu có */
        }

        /* Tiêu đề card - Thu nhỏ cho vừa cột 10% */
        .col-list .card-title {
            font-size: 0.9rem;
            margin-bottom: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .col-chart .card-title {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: #334155;
            font-weight: 600;
        }

        /* --- Nút Type Switcher --- */
        .type-switcher {
            display: flex;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .type-btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            color: #64748B;
            transition: all 0.3s ease;
        }

        .type-btn.active-income {
            background-color: #dcfce7;
            color: #15803d;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .type-btn.active-expense {
            background-color: #fee2e2;
            color: #b91c1c;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* --- Style cho Cột Phụ (Compact Mode) --- */
        .stat-item {
            display: flex;
            flex-direction: column;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.8rem;
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .stat-name {
            color: #64748B;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stat-val {
            color: #0f172a;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* --- Style Ngân sách bé xíu --- */
        .budget-alert-card {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
            background: #F8FAFC;
        }

        .budget-ok {
            border-left: 3px solid #22c55e;
        }

        .budget-over {
            border-left: 3px solid #ef4444;
            background: #fff5f5;
        }

        .budget-info-compact {
            font-size: 0.75rem;
            color: #334155;
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
        }
    </style>

    <div class="home-grid">

        <div class="col-chart card-box">

            <div class="type-switcher">
                <a href="{{ route('home', ['type' => 'income', 'month' => $monthParam]) }}"
                    class="type-btn {{ $type === 'income' ? 'active-income' : '' }}">
                    Thu nhập
                </a>
                <a href="{{ route('home', ['type' => 'expense', 'month' => $monthParam]) }}"
                    class="type-btn {{ $type === 'expense' ? 'active-expense' : '' }}">
                    Chi tiêu
                </a>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <div>
                    <a href="{{ route('home', ['type' => $type, 'month' => $prev]) }}"
                        style="color: #64748B; font-size: 0.9rem; margin-right: 15px;">
                        ← Tháng trước
                    </a>
                    <a href="{{ route('home', ['type' => $type, 'month' => $next]) }}"
                        style="color: #64748B; font-size: 0.9rem;">
                        Tháng sau →
                    </a>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 0.9rem; color: #64748B;">Tháng:</span>
                    <select id="monthSelect"
                        style="padding: 6px 10px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; color:#334155; font-weight:500;">
                        @foreach($months as $m)
                            <option value="{{ $m }}" {{ $m === $monthParam ? 'selected' : '' }}>
                                Tháng {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->format('m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin-bottom: 20px;">

            <h3 class="card-title">
                Phân tích {{ $type === 'income' ? 'nguồn thu' : 'chi tiêu' }}
            </h3>

            <div style="position: relative; height: 350px; width: 100%; display: flex; justify-content: center;">
                <canvas id="monthlyPieChart"></canvas>
                @if(empty($labels))
                    <div
                        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #94a3b8;">
                        <p style="margin: 0; font-size: 3rem;">∅</p>
                        <p>Chưa có dữ liệu</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-list card-box">
            <h3 class="card-title">Chi tiết danh mục</h3>

            <div>
                @forelse($cards as $name => $amt)
                    <div class="stat-item">
                        <span class="stat-name">{{ $name }}</span>
                        <span class="stat-val">{{ number_format($amt) }} đ</span>
                    </div>
                @empty
                    <p style="color: #94a3b8; font-style: italic; text-align: center;">Chưa có giao dịch.</p>
                @endforelse
            </div>

            @if(!empty($cards))
                <div
                    style="margin-top: 20px; padding-top: 15px; border-top: 2px dashed #f1f5f9; display: flex; justify-content: space-between;">
                    <strong style="color: #334155;">Tổng cộng</strong>
                    <strong style="color: {{ $type === 'income' ? '#166534' : '#991b1b' }}; font-size: 1.1rem;">
                        {{ number_format(array_sum($values)) }} đ
                    </strong>
                </div>
            @endif
        </div>

        <div class="col-list card-box">
            <h3 class="card-title">Ngân sách (Tháng này)</h3>

            @if($budgets->isEmpty())
                <p style="color: #94a3b8; font-size: 0.9rem;">Chưa thiết lập ngân sách.</p>

            @endif

            @foreach ($budgets as $b)
                @php
                    $selectedYear = \Carbon\Carbon::createFromFormat('Y-m', $monthParam)->year;
                    $selectedMonth = \Carbon\Carbon::createFromFormat('Y-m', $monthParam)->month;

                    $spent = \App\Models\Transaction::where('user_id', Auth::id())
                        ->where('type', 'expense')
                        ->where('category', $b->category)
                        ->whereYear('date', $selectedYear)
                        ->whereMonth('date', $selectedMonth)
                        ->sum('amount');

                    $over = $spent > $b->limit_amount;
                    $percent = $b->limit_amount > 0 ? ($spent / $b->limit_amount) * 100 : 0;
                @endphp

                <div class="budget-alert-card {{ $over ? 'budget-over' : 'budget-ok' }}">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span style="font-weight: 600; color: #334155;">{{ $b->category }}</span>
                        @if ($over)
                            <span title="Đã vượt ngân sách!">🔥</span>
                        @endif
                    </div>

                    <div style="font-size: 0.85rem; color: #64748B; margin-bottom: 5px;">
                        Đã chi: <b style="color: {{ $over ? '#dc2626' : '#334155' }}">{{ number_format($spent) }}</b>
                        <span style="font-size: 0.8rem;"> / {{ number_format($b->limit_amount) }}</span>
                    </div>

                    <div style="width: 100%; height: 4px; background: #e2e8f0; border-radius: 2px; overflow: hidden;">
                        <div
                            style="width: {{ min($percent, 100) }}%; height: 100%; background: {{ $over ? '#ef4444' : '#22c55e' }};">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = {!! json_encode($labels) !!};
        const values = {!! json_encode($values) !!};

        const ctx = document.getElementById('monthlyPieChart').getContext('2d');

        const bgColors = [
            '#FFADAD', '#FFD6A5', '#FDFFB6', '#CAFFBF',
            '#9BF6FF', '#A0C4FF', '#BDB2FF', '#FFC6FF', '#FFFFFC'
        ];

        if (values.length > 0) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: bgColors,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: { size: 11 }
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                }
            });
        }

        document.getElementById('monthSelect').addEventListener('change', function () {
            const m = this.value;
            const type = '{{ $type }}';
            const url = new URL(window.location.href);
            url.searchParams.set('month', m);
            url.searchParams.set('type', type);
            window.location.href = url.toString();
        });
    </script>

@endsection