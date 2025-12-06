@extends('layouts.master')

@section('title', 'Đăng ký')

@section('content')
    <div style="max-width:420px;margin:40px auto;padding:20px;border:1px solid #ddd;background:#fff;border-radius:8px;">
        <h2>Đăng ký</h2>

        @if($errors->any())
            <div style="color:red">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div style="margin-bottom:10px;">
                <label>Họ và tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:10px;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:10px;">
                <label>Mật khẩu</label>
                <input type="password" name="password" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:10px;">
                <label>Nhập lại mật khẩu</label>
                <input type="password" name="password_confirmation" required style="width:100%;padding:8px;">
            </div>
            <button type="submit"
                style="padding:10px 15px;background:#28a745;color:#fff;border:none;border-radius:6px;">Đăng ký</button>
        </form>
    </div>
@endsection