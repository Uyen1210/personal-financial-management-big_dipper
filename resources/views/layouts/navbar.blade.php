<style>
    /* Navbar Container */
    .navbar {
        background-color: #ffffff;
        padding: 15px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 15px rgba(176, 196, 222, 0.2);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .nav-logo {
        font-weight: 700;
        font-size: 1.25rem;
        color: #334155;
        text-decoration: none;
        margin-right: 40px;
        letter-spacing: -0.5px;
    }

    .nav-links {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .nav-item {
        color: #64748B;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .nav-item:hover {
        background-color: #E0F2FE;
        color: #0284C7;
    }

    .nav-user {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-left: auto;
    }

    .user-name {
        font-weight: 600;
        color: #334155;
        font-size: 0.9rem;
    }

    .btn-logout {
        background: none;
        border: 1px solid #fee2e2;
        color: #ef4444;
        padding: 6px 14px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .btn-logout:hover {
        background-color: #fef2f2;
        border-color: #ef4444;
    }

    .btn-register {
        background-color: #334155;
        color: white !important;
    }

    .btn-register:hover {
        background-color: #1e293b;
    }
</style>

<nav class="navbar">
    <div style="display: flex; align-items: center;">
        <a href="{{ route('home') }}" class="nav-logo">Big Dipper</a>

        @auth
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-item">Trang chủ</a>
                <a href="{{ route('calendar') }}" class="nav-item">Lịch</a>
                <a href="{{ route('transfer') }}" class="nav-item">Ghi chép</a>

                {{-- ⭐ MỤC MỚI: NGÂN SÁCH --}}
                <a href="{{ route('budget.index') }}" class="nav-item">Ngân sách</a>

                <a href="{{ route('ai') }}" class="nav-item">Trợ thủ AI</a>
                <a href="{{ route('compare') }}" class="nav-item">So sánh</a>
            </div>
        @endauth
    </div>

    <div class="nav-user">
        @auth
            <span class="user-name">Xin chào, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Đăng xuất</button>
            </form>
        @endauth

        @guest
            <div class="nav-links">
                <a href="{{ route('login') }}" class="nav-item">Đăng nhập</a>
                <a href="{{ route('register') }}" class="nav-item btn-register">Đăng ký</a>
            </div>
        @endguest
    </div>
</nav>