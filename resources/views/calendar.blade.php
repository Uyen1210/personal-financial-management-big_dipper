@extends('layouts.master')

@section('title', 'Lịch giao dịch')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <style>
        .card-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(176, 196, 222, 0.3);
            min-height: 80vh;
        }

        .income-text {
            color: #166534;
            background-color: #dcfce7;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 2px;
            font-weight: 600;
        }

        .expense-text {
            color: #991b1b;
            background-color: #fee2e2;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
        }


        .fc-daygrid-event {
            background: transparent !important;
            border: none !important;
            white-space: normal !important;
            margin-top: 2px;
        }

        .fc .fc-button-primary {
            background-color: #7F9FBA;
            border-color: #7F9FBA;
            text-transform: capitalize;
            font-weight: 500;
        }

        .fc .fc-button-primary:hover {
            background-color: #5a7d9a;
            border-color: #5a7d9a;
        }

        .fc .fc-toolbar-title {
            color: #334155;
            font-weight: 600;
        }

        .fc .fc-col-header-cell-cushion {
            color: #64748B;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 10px 0;
        }

        .fc-theme-standard td,
        .fc-theme-standard th {
            border-color: #f1f5f9;
        }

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
                locale: 'vi',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },

                events: "/calendar/events",

                eventContent: function (arg) {
                    let lines = arg.event.title.split("\n");
                    let html = "";

                    lines.forEach(function (line) {
                        if (line.includes("+")) {
                            html += `<div class='income-text'>${line}</div>`;
                        } else if (line.includes("-")) {
                            html += `<div class='expense-text'>${line}</div>`;
                        } else {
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