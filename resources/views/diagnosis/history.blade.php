@extends('layouts.app')
@section('title', 'سجل التشخيصات')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-clock-history me-2" style="color:var(--primary)"></i>
            سجل تشخيصاتي
        </div>
        <div class="topbar-subtitle">جميع عمليات التشخيص السابقة</div>
    </div>
    <a href="{{ route('diagnosis.index') }}" class="btn-primary-custom"
       style="text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> تشخيص جديد
    </a>
</div>

@if($logs->isEmpty())
<div class="card-dark" style="text-align:center;padding:60px">
    <i class="bi bi-journal-x" style="font-size:48px;color:var(--text-muted);display:block;margin-bottom:16px"></i>
    <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px">لا توجد تشخيصات بعد</div>
    <a href="{{ route('diagnosis.index') }}" class="btn-primary-custom mt-2"
       style="text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <i class="bi bi-search-heart"></i> ابدأ تشخيصك الأول
    </a>
</div>
@else
<div class="d-flex flex-column gap-3">
    @foreach($logs as $log)
    <div class="card-dark">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
            <div>
                <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px">
                    {{ $log->created_at->format('Y/m/d  H:i') }} —
                    {{ $log->created_at->diffForHumans() }}
                </div>
                <div style="font-size:17px;font-weight:700;color:#fff">
                    {{ $log->top_fault_name ?? 'غير محدد' }}
                </div>
                @if($log->top_cf)
                <div style="font-family:'Space Grotesk';font-size:13px;margin-top:4px;
                             color:{{ $log->top_cf >= 0.8 ? '#22c55e' : ($log->top_cf >= 0.5 ? '#f59e0b' : '#ef4444') }}">
                    درجة الثقة: {{ number_format($log->top_cf * 100, 1) }}%
                </div>
                @endif
            </div>
            <div>
                <span style="background:rgba(255,255,255,.05);color:var(--text-muted);
                             padding:4px 12px;border-radius:20px;font-size:12px">
                    {{ count($log->selected_symptom_ids ?? []) }} أعراض
                </span>
            </div>
        </div>

        @if(!empty($log->result) && count($log->result) > 1)
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border)">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px">الأعطال المحتملة الأخرى:</div>
            <div style="display:flex;flex-wrap:wrap;gap:5px">
                @foreach(array_slice($log->result, 1, 3) as $r)
                <span style="background:rgba(255,255,255,.05);color:var(--text-muted);
                             padding:3px 10px;border-radius:20px;font-size:12px">
                    {{ $r['fault_name'] }}
                    <span style="font-family:'Space Grotesk';color:var(--text-muted);font-size:11px">
                        ({{ number_format($r['cf_percent'], 0) }}%)
                    </span>
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endif
@endsection