<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام تشخيص السيارات الذكي')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --primary:    #f97316;
            --accent:     #06b6d4;
            --bg:         #0a0d14;
            --surface:    #111827;
            --surface2:   #1c2536;
            --border:     rgba(255,255,255,0.08);
            --text:       #e2e8f0;
            --text-muted: #94a3b8;
            --success:    #22c55e;
            --warning:    #f59e0b;
            --danger:     #ef4444;
            --radius:     14px;
            --radius-sm:  8px;
            --sidebar-w:  258px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ══ Sidebar ══════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; right: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--surface);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 20px 18px 16px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
            display: block;
        }

        .brand-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 9px;
            box-shadow: 0 4px 14px rgba(249,115,22,0.3);
        }

        .brand-name { font-size: 13px; font-weight: 800; color: #fff; line-height: 1.3; display: block; }
        .brand-sub  { font-size: 10px; color: var(--text-muted); letter-spacing: 0.3px; }

        /* Nav */
        .sidebar-nav { flex: 1; padding: 12px 10px; overflow-y: auto; }

        .nav-section {
            font-size: 10px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--text-muted);
            padding: 10px 10px 4px;
            margin-top: 6px;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px;
            border-radius: 9px;
            color: var(--text-muted);
            font-size: 13.5px; font-weight: 500;
            text-decoration: none;
            transition: all 0.18s;
            margin-bottom: 2px;
            position: relative;
        }

        .sidebar-link i { font-size: 15px; flex-shrink: 0; }

        .sidebar-link:hover {
            background: rgba(249,115,22,0.08);
            color: var(--text);
        }

        .sidebar-link.active {
            background: rgba(249,115,22,0.12);
            color: var(--primary);
            font-weight: 600;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            right: 0; top: 6px; bottom: 6px;
            width: 3px;
            background: var(--primary);
            border-radius: 2px 0 0 2px;
        }

        /* Footer */
        .sidebar-footer {
            padding: 14px 14px;
            border-top: 1px solid var(--border);
        }

        /* User card (when logged in) */
        .user-card {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            background: rgba(255,255,255,.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            text-decoration: none;
            transition: border-color .2s;
            margin-bottom: 8px;
        }
        .user-card:hover { border-color: rgba(249,115,22,.3); }

        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 800; color: #fff;
            flex-shrink: 0;
        }

        .user-name  { font-size: 13px; font-weight: 700; color: #fff; line-height: 1.2; }
        .user-role  { font-size: 10px; color: var(--text-muted); }

        .btn-logout {
            width: 100%;
            padding: 8px;
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.2);
            border-radius: 8px;
            color: #ef4444;
            font-family: 'Tajawal'; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-logout:hover { background: rgba(239,68,68,0.15); }

        /* Guest buttons */
        .btn-sidebar-login {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 14px;
            background: linear-gradient(135deg, var(--primary), #ea580c);
            border-radius: 10px;
            color: #fff;
            font-size: 13px; font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 8px;
            box-shadow: 0 4px 14px rgba(249,115,22,.25);
        }
        .btn-sidebar-login:hover { color: #fff; transform: translateY(-1px); }

        .btn-sidebar-register {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 9px 14px;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-sidebar-register:hover {
            border-color: rgba(249,115,22,.3);
            color: var(--primary);
        }

        /* ══ Main Content ══════════════════════════════════ */
        .main-content {
            margin-right: var(--sidebar-w);
            min-height: 100vh;
            padding: 28px 32px;
        }

        /* ══ Topbar ════════════════════════════════════════ */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .topbar-title {
            font-size: 20px; font-weight: 800; color: #fff;
            display: flex; align-items: center;
        }

        .topbar-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

        /* ══ Cards ═════════════════════════════════════════ */
        .card-dark {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
        }

        /* ══ Buttons ═══════════════════════════════════════ */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), #ea580c);
            color: #fff; border: none;
            border-radius: 10px;
            padding: 10px 22px;
            font-family: 'Tajawal'; font-weight: 700; font-size: 14px;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(249,115,22,0.3);
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(249,115,22,.42);
            color: #fff;
        }

        /* ══ Severity Badges ═══════════════════════════════ */
        .badge-severity-low      { background:rgba(34,197,94,.15);  color:#22c55e;  padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-severity-medium   { background:rgba(245,158,11,.15); color:#f59e0b;  padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-severity-high     { background:rgba(239,68,68,.15);  color:#ef4444;  padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-severity-critical { background:rgba(239,68,68,.25);  color:#fca5a5;  padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }

        /* ══ Flash Alerts ══════════════════════════════════ */
        .flash-alert {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: 10px;
            font-size: 14px; margin-bottom: 20px;
        }
        .flash-success { background:rgba(34,197,94,.1);  border:1px solid rgba(34,197,94,.25);  color:#22c55e; }
        .flash-error   { background:rgba(239,68,68,.1);  border:1px solid rgba(239,68,68,.25);  color:#ef4444; }

        /* ══ Mobile ════════════════════════════════════════ */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-right: 0; padding: 16px; }
            #menuToggle { display: flex !important; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══════════════════ SIDEBAR ══════════════════ --}}
<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <a href="{{ route('home') }}" class="sidebar-brand">
        <div class="brand-icon">🚗</div>
        <span class="brand-name">نظام تشخيص السيارات</span>
        <span class="brand-sub">Car Fault Diagnosis Expert System</span>
    </a>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- ── قسم التشخيص (متاح للجميع) ── --}}
        <div class="nav-section">التشخيص</div>

        <a href="{{ route('diagnosis.index') }}"
           class="sidebar-link {{ request()->routeIs('diagnosis.index') || request()->is('/') ? 'active' : '' }}">
            <i class="bi bi-search-heart"></i>
            تشخيص عطل جديد
        </a>

        @auth
        {{-- ── قسم حسابي (للمستخدمين المسجلين) ── --}}
        <div class="nav-section">حسابي</div>

        <a href="{{ route('profile.show') }}"
           class="sidebar-link {{ request()->routeIs('profile.show') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            ملفي الشخصي
        </a>

        <a href="{{ route('diagnosis.history') }}"
           class="sidebar-link {{ request()->routeIs('diagnosis.history') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            سجل تشخيصاتي
        </a>

        {{-- ── قسم الإدارة (للمديرين فقط) ── --}}
        @if(auth()->user()->is_admin)
        <div class="nav-section">الإدارة</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            لوحة التحكم
        </a>

        <a href="{{ route('admin.symptoms.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.symptoms.*') ? 'active' : '' }}">
            <i class="bi bi-ui-checks"></i>
            الأعراض
        </a>

        <a href="{{ route('admin.faults.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.faults.*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle"></i>
            الأعطال
        </a>

        <a href="{{ route('admin.rules.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.rules.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i>
            قواعد الاستدلال
        </a>

        <a href="{{ route('admin.logs.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            سجل التشخيصات
        </a>
        @endif
        @endauth

    </nav>

    {{-- Footer --}}
    <div class="sidebar-footer">
        @auth
        {{-- زر Profile قابل للنقر --}}
        <a href="{{ route('profile.show') }}" class="user-card" style="text-decoration:none">
            <div class="user-avatar">
                {{ mb_substr(auth()->user()->name, 0, 1) }}
            </div>
            <div style="min-width:0;flex:1">
                <div class="user-name">{{ Str::limit(auth()->user()->name, 18) }}</div>
                <div class="user-role">
                    @if(auth()->user()->is_admin)
                        <i class="bi bi-shield-check" style="color:var(--primary);font-size:9px"></i>
                        مدير النظام
                    @else
                        <i class="bi bi-person" style="font-size:9px"></i>
                        مستخدم
                    @endif
                </div>
            </div>
            <i class="bi bi-chevron-left" style="font-size:11px;color:var(--text-muted)"></i>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i>
                تسجيل الخروج
            </button>
        </form>

        @else
        {{-- ── زوار: زرا تسجيل الدخول والتسجيل ── --}}
        <a href="{{ route('login') }}" class="btn-sidebar-login">
            <i class="bi bi-box-arrow-in-right"></i>
            تسجيل الدخول
        </a>
        <a href="{{ route('register') }}" class="btn-sidebar-register">
            <i class="bi bi-person-plus"></i>
            إنشاء حساب جديد
        </a>

        <div style="text-align:center;margin-top:10px;font-size:11px;color:var(--text-muted);line-height:1.5">
            سجّل حساباً لحفظ<br>سجل تشخيصاتك
        </div>
        @endauth
    </div>

</aside>

{{-- ══════════════════ MAIN CONTENT ══════════════════ --}}
<main class="main-content">

    @if(session('success'))
    <div class="flash-alert flash-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="flash-alert flash-error">
        <i class="bi bi-x-circle-fill"></i>
        {{ session('error') }}
    </div>
    @endif

    @yield('content')
</main>

{{-- Mobile toggle --}}
<button id="menuToggle"
        onclick="document.getElementById('sidebar').classList.toggle('open')"
        style="display:none;position:fixed;bottom:22px;left:20px;z-index:2000;
               background:var(--primary);color:#fff;border:none;border-radius:50%;
               width:50px;height:50px;font-size:20px;
               align-items:center;justify-content:center;
               box-shadow:0 4px 18px rgba(249,115,22,.55);cursor:pointer">
    <i class="bi bi-list"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>