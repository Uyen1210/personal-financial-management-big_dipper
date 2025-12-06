<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Big Dipper</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <header>
        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang Chủ</a>
            <a href="{{ route('calendar') }}" class="{{ request()->routeIs('calendar') ? 'active' : '' }}">Calendar</a>
            <a href="{{ route('transfer.index') }}"
                class="{{ request()->routeIs('transfer.*') ? 'active' : '' }}">Transfer</a>
            <a href="{{ route('ai.index') }}" class="{{ request()->routeIs('ai.*') ? 'active' : '' }}">AI</a>
            <a href="{{ route('compare') }}" class="{{ request()->routeIs('compare') ? 'active' : '' }}">Compare</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>