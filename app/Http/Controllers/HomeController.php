<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Budget;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // ----- Lấy type và month -----
        $type = $request->get('type', 'expense');
        if (!in_array($type, ['income', 'expense'])) {
            $type = 'expense';
        }

        $monthParam = $request->get('month');
        $current = Carbon::now();

        if ($monthParam && preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            $selected = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } else {
            $selected = $current->copy()->startOfMonth();
            $monthParam = $selected->format('Y-m');
        }

        // ----- Navigation months -----
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $m = $current->copy()->subMonths($i)->startOfMonth();
            $months->push($m->format('Y-m'));
        }

        // ----- Query dữ liệu pie chart -----
        $year = $selected->year;
        $month = $selected->month;

        $rows = Transaction::where('user_id', $userId)
            ->where('type', $type)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        $labels = $rows->pluck('category')->toArray();
        $values = $rows->pluck('total')->map(fn($v) => (float) $v)->toArray();
        $cards = $rows->pluck('total', 'category')->toArray();

        $prev = $selected->copy()->subMonth()->format('Y-m');
        $next = $selected->copy()->addMonth()->format('Y-m');

        // ----- Lấy ngân sách đúng theo tháng đang chọn -----
        $selectedMonth = $monthParam;

        $budgets = Budget::where('user_id', $userId)
            ->where('month', $selectedMonth)
            ->get();

        return view('home', compact(
            'type',
            'monthParam',
            'months',
            'labels',
            'values',
            'cards',
            'prev',
            'next',
            'budgets'
        ));
    }
}
