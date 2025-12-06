<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Big Dipper - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        :root {
            /* Bảng màu Pastel Blue */
            --primary-pastel: #7F9FBA;
            --bg-body: #F5F9FC;
            --bg-white: #FFFFFF;
            --text-main: #334155;
            --text-light: #64748B;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-body);
            /* Nền xanh toàn màn hình */
            color: var(--text-main);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            /* Flexbox để Footer luôn ở đáy */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            /* Mở rộng chiều ngang một chút cho thoáng */
            margin: 40px auto;
            padding: 0 20px;
            width: 100%;
            /* Đảm bảo container linh hoạt */
            box-sizing: border-box;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            font-size: 0.9rem;
            margin-top: auto;
        }

        /* Link styles */
        a {
            color: var(--primary-pastel);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #5a7d9a;
        }

        h1,
        h2,
        h3 {
            color: #2c3e50;
            font-weight: 600;
        }
    </style>
</head>

<body>

    @include('layouts.navbar')

    <div class="container">
        @yield('content')
    </div>

    <footer>
        © {{ date('Y') }} Big Dipper. Designed with simplicity.
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>