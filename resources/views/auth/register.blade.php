@extends('layouts.guest')

@section('title', 'إنشاء حساب جديد')

@section('content')
<div class="login-card">

    {{-- Brand --}}
    <div class="brand-mark">🚗</div>
    <h1 class="login-title">إنشاء حساب جديد</h1>
    <p class="login-sub">سجّل لحفظ سجل تشخيصاتك ومتابعتها</p>

    <div class="divider">بيانات الحساب</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div class="mb-4">
            <label for="name" class="form-label">
                <i class="bi bi-person me-1"></i> الاسم الكامل
            </label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="مثال: أحمد محمد">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="form-label">
                <i class="bi bi-envelope me-1"></i> البريد الإلكتروني
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="example@mail.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label for="password" class="form-label">
                <i class="bi bi-lock me-1"></i> كلمة المرور
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••  (8 أحرف على الأقل)">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">
                <i class="bi bi-lock-fill me-1"></i> تأكيد كلمة المرور
            </label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   class="form-control"
                   placeholder="••••••••">
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-login">
            <i class="bi bi-person-plus me-2"></i>
            إنشاء الحساب
        </button>

    </form>

    {{-- Login link --}}
    <div class="login-footer" style="margin-top:18px">
        لديك حساب بالفعل؟
        <a href="{{ route('login') }}"
           style="color:var(--primary);font-weight:700;text-decoration:none;margin-right:4px">
            تسجيل الدخول
        </a>
    </div>

    {{-- Guest diagnosis --}}
    <div style="text-align:center;margin-top:12px;padding-top:12px;
                border-top:1px solid rgba(255,255,255,.06)">
        <a href="{{ route('diagnosis.index') }}"
           style="color:var(--muted);font-size:12px;text-decoration:none">
            <i class="bi bi-search-heart me-1" style="color:var(--primary)"></i>
            أو جرّب التشخيص بدون تسجيل
        </a>
    </div>

</div>
@endsection