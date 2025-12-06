<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class AIController extends Controller
{
    public function index()
    {
        $questions = [
            'Từ những hoạt động chi tiêu tháng này hãy giúp tôi lập kế hoạch chi tiêu tháng tới như thế nào là hợp lý?',
            'Dự đoán giao dịch lặp lại tháng này dựa trên chi tiêu các tháng gần nhất.',
            'Nhìn lại chi tiêu hôm nay và liệt kê top 3 chi tiêu cao nhất trong tháng.'
        ];

        return view('ai', compact('questions'));
    }

    public function ask(Request $request)
    {
        $userId = Auth::id();
        $question = $request->input('message', '');
        $mode = $request->input('mode', 'chat');

        $transactions = Transaction::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->limit(200)
            ->get(['type', 'amount', 'category', 'date', 'note']);

        $summary = [
            'total_income' => $transactions->where('type', 'income')->sum('amount'),
            'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
            'top_expense' => $transactions->where('type', 'expense')->sortByDesc('amount')->take(10)->values(),
            'recent_transactions' => $transactions->take(20)->values(),
        ];

        $formattedData = json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $apiKey = env('OPENROUTER_API_KEY');
        if (!$apiKey) {
            return response()->json(['reply' => 'Chưa cấu hình OPENROUTER_API_KEY'], 500);
        }

        if ($mode === 'options') {
            $userPrompt = "Dựa trên dữ liệu dưới đây, hãy đưa ra 3 gợi ý ngắn gọn:\n\n$formattedData\n\nYêu cầu: $question";
        } else {
            $userPrompt = "Bạn là chuyên gia tài chính cá nhân.\n\nDữ liệu:\n$formattedData\n\nCâu hỏi: $question";
        }

        try {
            $resp = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => 'openai/gpt-4o-mini',
                        'messages' => [
                            ['role' => 'system', 'content' => 'Bạn là trợ lý phân tích tài chính.'],
                            ['role' => 'user', 'content' => $userPrompt]
                        ],
                        'max_tokens' => 900
                    ]);
        } catch (\Exception $e) {
            return response()->json(['reply' => 'Lỗi API: ' . $e->getMessage()], 500);
        }

        if (!$resp->ok()) {
            return response()->json(['reply' => 'Lỗi OpenRouter: ' . $resp->body()], 500);
        }

        $json = $resp->json();
        $answer = $json['choices'][0]['message']['content'] ?? 'Không có phản hồi từ AI';

        return response()->json(['reply' => $answer]);
    }

}
