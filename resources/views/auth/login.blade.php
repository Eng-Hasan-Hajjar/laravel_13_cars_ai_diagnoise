@extends('layouts.guest')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="login-card">

    {{-- Brand --}}
    <div class="brand-mark">🚗</div>
    <h1 class="login-title">نظام تشخيص السيارات</h1>
    <p class="login-sub">Car Fault Diagnosis Expert System</p>

    <div class="divider">تسجيل الدخول</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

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
                   autofocus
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
                   autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="d-flex align-items-center gap-2 mb-4">
            <input type="checkbox"
                   name="remember"
                   id="remember"
                   class="form-check-input"
                   style="background:transparent;border-color:rgba(255,255,255,.2);
                          width:16px;height:16px;accent-color:var(--primary)">
            <label for="remember"
                   style="font-size:13px;color:var(--muted);cursor:pointer">
                تذكرني
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            تسجيل الدخول
        </button>

    </form>

    {{-- Divider --}}
    <div style="display:flex;align-items:center;gap:12px;margin:20px 0;
                color:rgba(148,163,184,.4);font-size:11px">
        <div style="flex:1;height:1px;background:rgba(255,255,255,.06)"></div>
        لا تملك حساباً؟
        <div style="flex:1;height:1px;background:rgba(255,255,255,.06)"></div>
    </div>

    {{-- Register button --}}
    <a href="{{ route('register') }}"
       style="display:flex;align-items:center;justify-content:center;gap:8px;
              padding:11px 14px;
              background:rgba(255,255,255,.04);
              border:1px solid rgba(255,255,255,.1);
              border-radius:12px;
              color:var(--text);font-family:'Tajawal';font-size:14px;font-weight:600;
              text-decoration:none;transition:all .2s"
       onmouseover="this.style.borderColor='rgba(249,115,22,.4)';this.style.color='#f97316'"
       onmouseout="this.style.borderColor='rgba(255,255,255,.1)';this.style.color='var(--text)'">
        <i class="bi bi-person-plus"></i>
        إنشاء حساب جديد مجاناً
    </a>

    {{-- Guest diagnosis --}}
    <div style="text-align:center;margin-top:14px">
        <a href="{{ route('diagnosis.index') }}"
           style="color:rgba(148,163,184,.6);font-size:12px;text-decoration:none">
            <i class="bi bi-search-heart me-1" style="color:var(--primary)"></i>
            المتابعة بدون تسجيل دخول
        </a>
    </div>

</div>
@endsection