<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TransferController extends Controller
{
    public function index($type = 'expense')
    {
        if (!in_array($type, ['income', 'expense'])) {
            $type = 'expense';
        }

        if (Schema::hasTable('categories')) {
            $categories = Category::where('type', $type)->pluck('name')->toArray();
        } else {
            $categories = $type === 'income'
                ? ['Lương', 'Đầu tư', 'Kinh doanh', 'Khác']
                : ['Ăn uống', 'Mua sắm', 'Giải trí', 'Hóa đơn', 'Di chuyển', 'Khác'];
        }

        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        return view('transfer', compact('type', 'categories', 'transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'amount' => $request->amount,
            'category' => $request->category,
            'date' => $request->date,
            'repeat' => $request->repeat ?? 'không lặp',
            'note' => $request->note,
        ]);

        return back()->with('success', 'Thêm giao dịch thành công!');
    }
}
