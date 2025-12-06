<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Lấy danh mục chỉ gồm EXPENSE
        $expenseCategories = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->distinct()
            ->pluck('category')
            ->toArray();

        // Lấy toàn bộ ngân sách của user
        $budgets = Budget::where('user_id', $userId)
            ->orderBy('month', 'desc')
            ->get();

        return view('budget', compact('expenseCategories', 'budgets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'category' => 'required|string',
            'limit_amount' => 'required|numeric|min:1'
        ]);

        // Dùng tháng người dùng chọn
        $month = $request->month;

        // Mỗi tháng - mỗi danh mục chỉ có 1 ngân sách
        Budget::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'month' => $month,
                'category' => $request->category
            ],
            [
                'limit_amount' => $request->limit_amount
            ]
        );

        return back()->with('success', "Đã lưu ngân sách tháng $month!");
    }

    public function delete($id)
    {
        $budget = Budget::where('user_id', Auth::id())->findOrFail($id);
        $budget->delete();

        return back()->with('success', 'Đã xóa ngân sách!');
    }
}
