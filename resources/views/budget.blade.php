@extends('layouts.master')

@section('title', 'Quản lý ngân sách')

@section('content')
    <style>
        /* --- Layout 2 cột (Giống trang Transfer) --- */
        .dashboard-layout {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        /* Khung trắng bo góc */
        .card-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(176, 196, 222, 0.3);
        }

        .col-left {
            flex: 3.5;
            min-width: 300px;
        }

        .col-right {
            flex: 6.5;
        }

        /* --- Form Styles --- */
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
        }

        input:focus,
        select:focus {
            border-color: #7F9FBA;
            box-shadow: 0 0 0 3px rgba(127, 159, 186, 0.2);
        }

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

        /* --- Style riêng cho trang Budget (Cột phải) --- */

        /* Lưới hiển thị các thẻ ngân sách */
        .budget-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            /* Tự động chia cột */
            gap: 20px;
        }

        /* Thẻ ngân sách con (Mini Cards) */
        .budget-card {
            background-color: #F8FAFC;
            /* Màu xám xanh rất nhạt */
            border: 1px solid #F1F5F9;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .budget-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-color: #e2e8f0;
        }

        .budget-category {
            font-weight: 600;
            color: #334155;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .budget-amount {
            font-size: 0.95rem;
            color: #64748B;
            margin-bottom: 15px;
        }

        .budget-amount b {
            color: #0f172a;
            font-size: 1.1rem;
        }

        /* Nút hành động nhỏ (Sửa/Xóa) */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: auto;
            /* Đẩy xuống đáy thẻ */
        }

        .btn-mini {
            flex: 1;
            padding: 8px;
            border-radius: 6px;
            font-size: 0.85rem;
            text-align: center;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-edit {
            background: #e0f2fe;
            color: #0284c7;
        }

        .btn-edit:hover {
            background: #bae6fd;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        /* Responsive mobile */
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

    <h2 style="margin-bottom: 20px; color: #334155;">Thiết lập Ngân sách</h2>

    @if(session('success'))
        <div style="padding: 15px; background: #d1fae5; color: #065f46; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-layout">

        <div class="col-left card-box">
            <h3 style="margin-top:0; margin-bottom:20px; color:#334155; font-size:1.1rem;">
                Tạo / Cập nhật
            </h3>

            <form action="{{ route('budget.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Áp dụng cho tháng</label>
                    <input type="month" name="month" value="{{ now()->format('Y-m') }}" required>
                </div>

                <div class="form-group">
                    <label>Danh mục chi tiêu</label>
                    <select name="category" required>
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($expenseCategories as $cate)
                            <option value="{{ $cate }}">{{ $cate }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Số tiền tối đa (VNĐ)</label>
                    <input type="number" name="limit_amount" min="1" required placeholder="Ví dụ: 3000000">
                </div>

                <button type="submit" class="btn-submit">Lưu ngân sách</button>
            </form>
        </div>

        <div class="col-right card-box">
            <h3 style="margin-top:0; margin-bottom:20px; color:#334155; font-size:1.1rem;">
                Danh sách ngân sách hiện có
            </h3>

            <div class="budget-grid">
                @forelse($budgets as $b)
                    <div class="budget-card">
                        <div>
                            <div class="budget-category">{{ $b->category }}</div>
                            <div class="budget-amount">
                                Giới hạn: <b>{{ number_format($b->limit_amount) }}</b> đ
                            </div>
                        </div>

                        <div class="action-buttons">
                            <a href="#" class="btn-mini btn-edit"
                                onclick="editBudget('{{ $b->category }}', '{{ $b->limit_amount }}')">
                                Sửa
                            </a>

                            <a href="{{ route('budget.delete', $b->id) }}" class="btn-mini btn-delete"
                                onclick="return confirm('Bạn chắc muốn xóa ngân sách này?')">
                                Xóa
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; color: #94a3b8; padding: 40px;">
                        Chưa có ngân sách nào được thiết lập.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function editBudget(category, amount) {
            // Tự động điền dữ liệu vào form bên trái
            const catSelect = document.querySelector('select[name="category"]');
            const amtInput = document.querySelector('input[name="limit_amount"]');

            if (catSelect && amtInput) {
                catSelect.value = category;
                amtInput.value = amount;

                // Cuộn màn hình lên đầu (trên mobile) hoặc focus vào ô input
                amtInput.focus();

                // Hiệu ứng nhấp nháy nhẹ để người dùng biết form đã nhận dữ liệu
                amtInput.style.backgroundColor = "#f0f9ff";
                setTimeout(() => {
                    amtInput.style.backgroundColor = "#fff";
                }, 300);
            }
        }
    </script>

@endsection