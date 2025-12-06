@extends('layouts.master')

@section('title', 'Ghi chép giao dịch')

@section('content')
    <style>
        /* Layout chia 2 cột */
        .dashboard-layout {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            /* Căn hàng đầu bằng nhau */
        }

        /* Định dạng chung cho các Card (Khung trắng) */
        .card-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(176, 196, 222, 0.3);
        }

        /* Cột bên trái: Form (chiếm 35% chiều rộng) */
        .col-left {
            flex: 3.5;
            min-width: 300px;
        }

        /* Cột bên phải: Lịch sử (chiếm 65% chiều rộng) */
        .col-right {
            flex: 6.5;
        }

        /* Style cho các ô Input và Select */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #334155;
            font-size: 0.9rem;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s;
            box-sizing: border-box;
            /* Đảm bảo padding không làm vỡ layout */
        }

        input:focus,
        select:focus {
            border-color: #7F9FBA;
            /* Màu xanh pastel nhấn */
            box-shadow: 0 0 0 3px rgba(127, 159, 186, 0.2);
        }

        /* Nút Submit */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #7F9FBA;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background-color: #5a7d9a;
        }

        /* Nút chuyển đổi loại (Thu nhập / Chi tiêu) */
        .toggle-type {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .toggle-btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        /* Style cho Bảng (Table) */
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            text-align: left;
            padding: 15px;
            color: #64748B;
            font-weight: 600;
            border-bottom: 2px solid #f1f5f9;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .custom-table td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.95rem;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        /* Responsive: Trên điện thoại sẽ tự động xếp chồng lên nhau */
        @media (max-width: 768px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .col-left,
            .col-right {
                width: 100%;
                flex: none;
            }
        }
    </style>

    <h2 style="margin-bottom: 20px; color: #334155;">Ghi chép tài chính</h2>

    @if(session('success'))
        <div style="padding: 15px; background: #d1fae5; color: #065f46; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-layout">

        <div class="col-left card-box">
            <h3 style="margin-top:0; margin-bottom:20px; color:#334155; font-size:1.1rem;">
                Thêm giao dịch mới
            </h3>

            <div class="toggle-type">
                <a href="{{ route('transfer', 'expense') }}" class="toggle-btn" style="background: {{ $type === 'expense' ? '#fecaca' : '#f1f5f9' }}; 
                          color: {{ $type === 'expense' ? '#b91c1c' : '#64748B' }};">
                    Chi tiêu
                </a>

                <a href="{{ route('transfer', 'income') }}" class="toggle-btn" style="background: {{ $type === 'income' ? '#bbf7d0' : '#f1f5f9' }}; 
                          color: {{ $type === 'income' ? '#15803d' : '#64748B' }};">
                    Thu nhập
                </a>
            </div>

            <form action="{{ route('transfer.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">

                <div class="form-group">
                    <label>Số tiền (VNĐ)</label>
                    <input type="number" name="amount" required placeholder="Ví dụ: 50000">
                </div>

                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category" required>
                        @foreach($categories as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Ngày giao dịch</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group">
                    <label>Lặp lại</label>
                    <select name="repeat">
                        <option value="không lặp">Không lặp</option>
                        <option value="hằng ngày">Hằng ngày</option>
                        <option value="hằng tuần">Hằng tuần</option>
                        <option value="hằng tháng">Hằng tháng</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ghi chú</label>
                    <input type="text" name="note" placeholder="Ví dụ: Tiền ăn sáng...">
                </div>

                <button type="submit" class="btn-submit">
                    Lưu giao dịch
                </button>
            </form>
        </div>

        <div class="col-right card-box">
            <h3 style="margin-top:0; margin-bottom:20px; color:#334155; font-size:1.1rem;">
                Lịch sử gần đây
            </h3>

            <div style="overflow-x: auto;">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Loại</th>
                            <th>Danh mục</th>
                            <th>Số tiền</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t->date)->format('d/m/Y') }}</td>

                                <td>
                                    @if($t->type === 'income')
                                        <span
                                            style="background:#dcfce7; color:#166534; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight:600;">Thu
                                            nhập</span>
                                    @else
                                        <span
                                            style="background:#fee2e2; color:#991b1b; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight:600;">Chi
                                            tiêu</span>
                                    @endif
                                </td>

                                <td>{{ $t->category }}</td>

                                <td style="font-weight: 500;">
                                    {{ number_format($t->amount) }} đ
                                </td>

                                <td style="color: #64748B;">{{ $t->note }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">
                                    Chưa có giao dịch nào được ghi lại.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection