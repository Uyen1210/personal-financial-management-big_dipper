@extends('layouts.master')

@section('title', 'Lịch giao dịch')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <style>
        /* 1. Tạo Card Layout bao quanh lịch */
        .card-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            /* Bo góc */
            box-shadow: 0 4px 20px -2px rgba(176, 196, 222, 0.3);
            /* Bóng xanh nhẹ */
            min-height: 80vh;
            /* Chiều cao tối thiểu để trang trông cân đối */
        }

        /* 2. Custom text hiển thị tiền (có thêm nền nhẹ cho dễ đọc) */
        .income-text {
            color: #166534;
            /* Xanh lá đậm */
            background-color: #dcfce7;
            /* Nền xanh lá nhạt */
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 2px;
            font-weight: 600;
        }

        .expense-text {
            color: #991b1b;
            /* Đỏ đậm */
            background-color: #fee2e2;
            /* Nền đỏ nhạt */
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* 3. Tùy biến giao diện FullCalendar theo tông Pastel */

        /* Ẩn style mặc định của event để dùng style custom ở trên */
        .fc-daygrid-event {
            background: transparent !important;
            border: none !important;
            white-space: normal !important;
            /* Cho phép xuống dòng nếu dài */
            margin-top: 2px;
        }

        /* Đổi màu các nút bấm (Next, Prev, Today) sang xanh Pastel */
        .fc .fc-button-primary {
            background-color: #7F9FBA;
            border-color: #7F9FBA;
            text-transform: capitalize;
            /* Chữ thường đẹp hơn */
            font-weight: 500;
        }

        .fc .fc-button-primary:hover {
            background-color: #5a7d9a;
            border-color: #5a7d9a;
        }

        /* Màu tiêu đề tháng */
        .fc .fc-toolbar-title {
            color: #334155;
            font-weight: 600;
        }

        /* Header các thứ trong tuần (Sun, Mon...) */
        .fc .fc-col-header-cell-cushion {
            color: #64748B;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 10px 0;
        }

        /* Viền bảng nhạt hơn cho tinh tế */
        .fc-theme-standard td,
        .fc-theme-standard th {
            border-color: #f1f5f9;
        }

        /* Highlight ngày hôm nay */
        .fc-day-today {
            background-color: #f0f9ff !important;
        }
    </style>

    <div class="card-box">
        <div id="calendar"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                initialView: 'dayGridMonth',
                height: 'auto',
                displayEventTime: false,
                locale: 'vi', // Hiển thị tiếng Việt (nếu thư viện hỗ trợ)

                // Nút điều hướng
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: '' // Ẩn nút chọn view tuần/ngày để gọn gàng
                },

                events: "/calendar/events",

                eventContent: function (arg) {
                    let lines = arg.event.title.split("\n");
                    let html = "";

                    lines.forEach(function (line) {
                        // Thêm logic xử lý hiển thị
                        if (line.includes("+")) {
                            html += `<div class='income-text'>${line}</div>`;
                        } else if (line.includes("-")) {
                            html += `<div class='expense-text'>${line}</div>`;
                        } else {
                            // Trường hợp khác (nếu có)
                            html += `<div style='font-size:0.85rem; color:#334155'>${line}</div>`;
                        }
                    });

                    return { html: html };
                }
            });

            calendar.render();
        });
    </script>

@endsection