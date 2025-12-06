@extends('layouts.master')

@section('title', 'Trợ thủ AI')

@section('content')
    <style>
        .chat-container {
            max-width: 700px;
            margin: 0 auto;
        }

        #chat-box {
            border: 1px solid #e5e7eb;
            padding: 16px;
            border-radius: 10px;
            min-height: 240px;
            background: #ffffff;
            margin-bottom: 16px;
            overflow-y: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            font-size: 15px;
        }

        .msg-user {
            background: #e8f0ff;
            padding: 10px 14px;
            border-radius: 8px;
            margin: 6px 0;
            width: fit-content;
            max-width: 90%;
            font-weight: 500;
            white-space: pre-wrap;
        }

        .msg-ai {
            background: #f3f4f6;
            padding: 10px 14px;
            border-radius: 8px;
            margin: 6px 0;
            width: fit-content;
            max-width: 90%;
            white-space: pre-wrap;
        }

        .chat-row {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .chat-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        .chat-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        .btn-send {
            padding: 12px 18px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-send:hover {
            background: #1d4ed8;
        }

        .btn-option {
            padding: 12px;
            background: #bae6fd;
            color: #0284c7;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-option:hover {
            background: #e0f2fe;
        }
    </style>

    <h2 style="margin-bottom:12px;">Trợ thủ AI</h2>

    <div class="chat-container">

        <div id="chat-box">
            <p><i>Chọn một câu hỏi hoặc chat trực tiếp với AI...</i></p>
        </div>

        {{-- Ô chat tự do --}}
        <div class="chat-row">
            <input id="chat-input" type="text" placeholder="Nhập câu hỏi của bạn..." class="chat-input">
            <button onclick="sendChat()" class="btn-send">Gửi</button>
        </div>

        {{-- 3 câu hỏi mẫu --}}
        <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($questions as $q)
                <button onclick="askOption('{{ addslashes($q) }}')" class="btn-option">
                    {{ $q }}
                </button>
            @endforeach
        </div>
    </div>

    <script>
        function appendUserMessage(text) {
            const chat = document.getElementById('chat-box');
            chat.innerHTML += `<div class="msg-user">Bạn: ${text}</div>`;
        }

        function appendAIMessage(text) {
            const chat = document.getElementById('chat-box');
            chat.innerHTML += `<div class="msg-ai">AI: ${text}</div>`;
        }

        // Gửi câu hỏi mẫu
        function askOption(question) {
            appendUserMessage(question);

            fetch('{{ route('ai.ask') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    mode: 'options',
                    message: question
                })
            })
                .then(r => r.json())
                .then(data => {
                    appendAIMessage(data.reply);
                    chat.scrollTop = chat.scrollHeight;
                })
                .catch(() => appendAIMessage("Lỗi khi gọi API"));
        }

        // Chat tự do
        function sendChat() {
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if (!text) return;
            input.value = "";

            appendUserMessage(text);

            fetch('{{ route('ai.ask') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    mode: 'chat',
                    message: text
                })
            })
                .then(r => r.json())
                .then(data => appendAIMessage(data.reply))
                .catch(() => appendAIMessage("Lỗi AI"));
        }
    </script>
@endsection