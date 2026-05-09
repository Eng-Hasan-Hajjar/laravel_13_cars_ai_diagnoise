@extends('layouts.app')
@section('title', 'سجل التشخيصات')

@section('content')

<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-journal-text me-2" style="color:var(--primary)"></i>
            سجل جميع التشخيصات
        </div>
        <div class="topbar-subtitle">
            إجمالي: {{ $logs->total() }} تشخيص مسجّل في النظام
        </div>
    </div>
    <a href="{{ route('admin.dashboard') }}"
       style="color:var(--text-muted);text-decoration:none;font-size:14px;
              display:flex;align-items:center;gap:6px">
        <i class="bi bi-arrow-right"></i> لوحة التحكم
    </a>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(249,115,22,.2)">
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;
                        text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">
                الإجمالي
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;
                        font-weight:700;color:#fff">
                {{ number_format($logs->total()) }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(34,197,94,.2)">
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;
                        text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">
                اليوم
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;
                        font-weight:700;color:#22c55e">
                {{ \App\Models\DiagnosisLog::whereDate('created_at', today())->count() }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(6,182,212,.2)">
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;
                        text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">
                هذا الأسبوع
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;
                        font-weight:700;color:#06b6d4">
                {{ \App\Models\DiagnosisLog::whereBetween('created_at',[now()->startOfWeek(),now()])->count() }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(139,92,246,.2)">
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;
                        text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">
                بواسطة زوار
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:28px;
                        font-weight:700;color:#8b5cf6">
                {{ \App\Models\DiagnosisLog::whereNull('user_id')->count() }}
            </div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card-dark">
    @if($logs->isEmpty())
        <div style="text-align:center;padding:60px;color:var(--text-muted)">
            <i class="bi bi-inbox" style="font-size:48px;display:block;margin-bottom:14px"></i>
            <div style="font-size:16px;font-weight:600;color:#fff;margin-bottom:6px">
                لا توجد تشخيصات بعد
            </div>
            <p style="font-size:13px">ستظهر هنا جميع عمليات التشخيص التي يجريها المستخدمون</p>
            <a href="{{ route('diagnosis.index') }}"
               class="btn-primary-custom mt-3"
               style="text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                <i class="bi bi-search-heart"></i> جرّب التشخيص الآن
            </a>
        </div>
    @else
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;font-size:13px">
                <thead>
                    <tr style="border-bottom:1px solid var(--border)">
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">#</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">المستخدم</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">عدد الأعراض</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">العطل الرئيسي</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">درجة الثقة</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">عدد النتائج</th>
                        <th style="padding:12px 10px;color:var(--text-muted);font-weight:600;
                                   text-align:right;white-space:nowrap">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr style="border-bottom:1px solid rgba(255,255,255,.04);
                               transition:background .15s"
                        onmouseover="this.style.background='rgba(255,255,255,.02)'"
                        onmouseout="this.style.background='transparent'">

                        {{-- ID --}}
                        <td style="padding:12px 10px;color:var(--text-muted);
                                   font-family:'Space Grotesk',sans-serif">
                            {{ $log->id }}
                        </td>

                        {{-- User --}}
                        <td style="padding:12px 10px">
                            @if($log->user)
                                <div style="font-weight:600;color:#fff;font-size:13px">
                                    {{ $log->user->name }}
                                </div>
                                <div style="font-size:11px;color:var(--text-muted)">
                                    {{ $log->user->email }}
                                </div>
                            @else
                                <div style="display:flex;align-items:center;gap:6px">
                                    <span style="color:var(--text-muted);font-size:12px">
                                        <i class="bi bi-person-dash"></i> زائر
                                    </span>
                                </div>
                                @if($log->ip_address)
                                <div style="font-family:'Space Grotesk',sans-serif;
                                            font-size:10px;color:rgba(148,163,184,.5)">
                                    {{ $log->ip_address }}
                                </div>
                                @endif
                            @endif
                        </td>

                        {{-- Symptom Count --}}
                        <td style="padding:12px 10px">
                            <span style="font-family:'Space Grotesk',sans-serif;
                                         font-size:15px;font-weight:700;color:var(--accent)">
                                {{ count($log->selected_symptom_ids ?? []) }}
                            </span>
                            <span style="font-size:11px;color:var(--text-muted)"> عرض</span>
                        </td>

                        {{-- Top Fault --}}
                        <td style="padding:12px 10px">
                            @if($log->top_fault_name)
                                <span style="font-weight:600;color:#fff;font-size:13px">
                                    {{ $log->top_fault_name }}
                                </span>
                            @else
                                <span style="color:var(--text-muted);font-size:12px">—</span>
                            @endif
                        </td>

                        {{-- CF --}}
                        <td style="padding:12px 10px">
                            @if($log->top_cf)
                                @php $cf = $log->top_cf; @endphp
                                <div style="display:flex;align-items:center;gap:8px">
                                    <div style="width:50px;height:5px;
                                                background:rgba(255,255,255,.06);
                                                border-radius:3px;flex-shrink:0">
                                        <div style="height:5px;border-radius:3px;
                                            width:{{ round($cf*100) }}%;
                                            background:{{ $cf>=0.8 ? '#22c55e' : ($cf>=0.5 ? '#f59e0b' : '#ef4444') }}">
                                        </div>
                                    </div>
                                    <span style="font-family:'Space Grotesk',sans-serif;
                                                 font-size:13px;font-weight:700;
                                                 color:{{ $cf>=0.8 ? '#22c55e' : ($cf>=0.5 ? '#f59e0b' : '#ef4444') }}">
                                        {{ number_format($cf*100, 1) }}%
                                    </span>
                                </div>
                            @else
                                <span style="color:var(--text-muted)">—</span>
                            @endif
                        </td>

                        {{-- Result Count --}}
                        <td style="padding:12px 10px">
                            <span style="font-family:'Space Grotesk',sans-serif;
                                         color:var(--text-muted);font-size:13px">
                                {{ count($log->result ?? []) }}
                            </span>
                            <span style="font-size:11px;color:var(--text-muted)"> عطل</span>
                        </td>

                        {{-- Date --}}
                        <td style="padding:12px 10px">
                            <div style="color:var(--text);font-size:12px;font-weight:500">
                                {{ $log->created_at->format('Y/m/d') }}
                            </div>
                            <div style="color:var(--text-muted);font-size:11px">
                                {{ $log->created_at->format('H:i') }}
                                &nbsp;·&nbsp;
                                {{ $log->created_at->diffForHumans() }}
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    @endif
</div>

@endsection