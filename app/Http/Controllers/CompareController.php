<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CompareController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $months = collect(range(0, 5))->map(function ($i) {
            return Carbon::now()->subMonths($i)->format('Y-m');
        })->reverse()->values();

        $data = [];
        foreach ($months as $month) {
            [$year, $m] = explode('-', $month);

            $current = Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereYear('date', $year)
                ->whereMonth('date', $m)
                ->sum('amount');

            $previous = Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereYear('date', $year - 1)
                ->whereMonth('date', $m)
                ->sum('amount');

            $data[$month] = [
                'current' => round($current / 1000000, 1),
                'last' => round($previous / 1000000, 1)
            ];
        }

        return view('compare', compact('data'));
    }
}
