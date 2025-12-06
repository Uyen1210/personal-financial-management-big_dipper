<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar');
    }

    public function getEvents(Request $request)
    {
        $userId = Auth::id();

        $start = Carbon::parse($request->start)->startOfDay();
        $end = Carbon::parse($request->end)->endOfDay();

        $rows = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$start, $end])
            ->selectRaw('date, 
            SUM(CASE WHEN type="income" THEN amount ELSE 0 END) as total_income,
            SUM(CASE WHEN type="expense" THEN amount ELSE 0 END) as total_expense
        ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $events = [];

        foreach ($rows as $row) {

            $income = $row->total_income > 0 ? '+' . number_format($row->total_income) : '';
            $expense = $row->total_expense > 0 ? '-' . number_format($row->total_expense) : '';

            // chỉ hiện nếu có dữ liệu
            $title = trim($income . "\n" . $expense);

            $events[] = [
                'title' => $title,
                'start' => $row->date,
                'allDay' => true,
                'display' => 'block',
                'textColor' => '#000',
            ];
        }

        return response()->json($events);
    }

}
