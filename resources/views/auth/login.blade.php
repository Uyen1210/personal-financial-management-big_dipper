@extends('layouts.master')

@section('title', 'Đăng nhập')

@section('content')
    <div style="max-width:420px;margin:40px auto;padding:20px;border:1px solid #ddd;background:#fff;border-radius:8px;">
        <h2>Đăng nhập</h2>

        @if(session('success'))
            <div style="color:green">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div style="color:red">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div style="margin-bottom:10px;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:10px;">
                <label>Mật khẩu</label>
                <input type="password" name="password" required style="width:100%;padding:8px;">
            </div>
            <button type="submit"
                style="padding:10px 15px;background:#007bff;color:#fff;border:none;border-radius:6px;">Đăng nhập</button>
        </form>
    </div>
@endsection