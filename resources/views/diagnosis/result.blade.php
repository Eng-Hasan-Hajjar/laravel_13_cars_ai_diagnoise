@extends('layouts.app')

@section('title', 'نتائج التشخيص')

@push('styles')
<style>
    .result-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        transition: border-color .2s;
        position: relative;
        overflow: hidden;
    }
    .result-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 4px;
        height: 100%;
        border-radius: 0 16px 16px 0;
    }
    .result-card.top::before  { background: var(--primary); }
    .result-card.high::before { background: #ef4444; }
    .result-card.mid::before  { background: #f59e0b; }
    .result-card.low::before  { background: #64748b; }

    .cf-ring {
        width: 80px; height: 80px;
        flex-shrink: 0;
    }

    .repair-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
    }
    .repair-step:last-child { border-bottom: none; }
    .step-num {
        width: 24px; height: 24px;
        border-radius: 50%;
        background: rgba(249,115,22,.2);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700;
        flex-shrink: 0;
        font-family: 'Space Grotesk';
    }

    .symptom-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(6,182,212,.1);
        border: 1px solid rgba(6,182,212,.2);
        color: #06b6d4;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .explanation-box {
        background: rgba(249,115,22,.05);
        border: 1px solid rgba(249,115,22,.15);
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.7;
    }
</style>
@endpush

@section('content')

{{-- Topbar --}}
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-clipboard2-pulse me-2" style="color:var(--primary)"></i>
            نتائج التشخيص
        </div>
        <div class="topbar-subtitle">
            تم تحليل {{ $selectedSymptoms->count() }} عرض — وجد {{ count($results) }} عطل محتمل
        </div>
    </div>
    <a href="{{ route('diagnosis.index') }}" class="btn-primary-custom" style="text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-arrow-right"></i> تشخيص جديد
    </a>
</div>

{{-- Selected Symptoms Summary --}}
<div class="card-dark mb-4">
    <div style="font-size:13px;font-weight:700;color:var(--text-muted);margin-bottom:10px;
                text-transform:uppercase;letter-spacing:1px">
        الأعراض التي أدخلتها
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:6px">
        @foreach($selectedSymptoms as $sym)
        <span class="symptom-tag">
            <i class="{{ $sym->icon ?: 'bi bi-tools' }}"></i>
            {{ $sym->name_ar }}
        </span>
        @endforeach
    </div>
</div>

{{-- No results --}}
@if(empty($results))
<div class="card-dark" style="text-align:center;padding:60px">
    <i class="bi bi-question-circle" style="font-size:48px;color:var(--text-muted);display:block;margin-bottom:16px"></i>
    <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:8px">لم يُعثر على نتائج</div>
    <p style="color:var(--text-muted);font-size:14px;margin-bottom:24px">
        لا تتطابق الأعراض المدخلة مع أي قاعدة في النظام. جرّب إضافة المزيد من الأعراض.
    </p>
    <a href="{{ route('diagnosis.index') }}" class="btn-primary-custom" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <i class="bi bi-arrow-right"></i> العودة للتشخيص
    </a>
</div>
@else

{{-- Results --}}
<div class="row g-3">
@foreach($results as $index => $result)
@php
    $tier = match(true) {
        $index === 0         => 'top',
        $result['cf'] >= 0.7 => 'high',
        $result['cf'] >= 0.4 => 'mid',
        default              => 'low',
    };
    $cfColor = match(true) {
        $result['cf'] >= 0.8 => '#22c55e',
        $result['cf'] >= 0.5 => '#f59e0b',
        default               => '#ef4444',
    };
    $cfPct = $result['cf_percent'];
@endphp

<div class="col-12 {{ $index === 0 ? '' : 'col-lg-6' }}">
    <div class="result-card {{ $tier }}">

        {{-- Top badge --}}
        @if($index === 0)
        <div style="position:absolute;top:16px;left:16px;background:var(--primary);
                    color:#fff;font-size:11px;font-weight:700;padding:3px 10px;
                    border-radius:20px;letter-spacing:.5px">
            ★ الأكثر احتمالاً
        </div>
        @endif

        {{-- Header --}}
        <div class="d-flex align-items-start gap-3 mb-3" style="margin-top:{{ $index===0?'20px':'0' }}">
            {{-- CF Ring --}}
            <div style="position:relative;width:72px;height:72px;flex-shrink:0">
                <svg width="72" height="72" viewBox="0 0 72 72" style="transform:rotate(-90deg)">
                    <circle cx="36" cy="36" r="28" fill="none" stroke="rgba(255,255,255,.06)" stroke-width="6"/>
                    <circle cx="36" cy="36" r="28" fill="none"
                            stroke="{{ $cfColor }}"
                            stroke-width="6"
                            stroke-linecap="round"
                            stroke-dasharray="{{ 2 * pi() * 28 }}"
                            stroke-dashoffset="{{ 2 * pi() * 28 * (1 - $result['cf']) }}"
                            style="transition:stroke-dashoffset 1s ease"/>
                </svg>
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
                            font-family:'Space Grotesk';font-size:14px;font-weight:700;color:{{ $cfColor }}">
                    {{ $cfPct }}%
                </div>
            </div>

            {{-- Fault Info --}}
            <div style="flex:1;min-width:0">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <span class="badge-severity-{{ $result['severity'] }}"
                          style="font-size:11px;padding:3px 10px;border-radius:20px;font-weight:600">
                        {{ $result['severity_label'] }}
                    </span>
                    <span style="font-size:11px;color:var(--text-muted);background:rgba(255,255,255,.05);
                                 padding:3px 10px;border-radius:20px">
                        {{ $result['category'] }}
                    </span>
                </div>
                <h3 style="font-size:{{ $index===0?'20':'17' }}px;font-weight:800;color:#fff;margin:0 0 4px">
                    {{ $result['fault_name'] }}
                </h3>
                <p style="font-size:12px;color:var(--text-muted);margin:0">{{ $result['fault_name_en'] }}</p>
            </div>
        </div>

        @if($result['description'])
        <p style="font-size:14px;color:var(--text-muted);margin-bottom:14px;line-height:1.6">
            {{ $result['description'] }}
        </p>
        @endif

        {{-- Matched Symptoms --}}
        @if(!empty($result['matched_symptoms']))
        <div class="mb-3">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;font-weight:600">الأعراض المطابقة:</div>
            <div style="display:flex;flex-wrap:wrap;gap:5px">
                @foreach($result['matched_symptoms'] as $symName)
                <span class="symptom-tag">
                    <i class="bi bi-check2"></i> {{ $symName }}
                </span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Cost Estimate --}}
        @if($result['cost_min'] || $result['cost_max'])
        <div style="background:rgba(255,255,255,.03);border:1px solid var(--border);
                    border-radius:8px;padding:10px 14px;margin-bottom:14px;
                    display:flex;align-items:center;gap:8px;font-size:13px">
            <i class="bi bi-currency-dollar" style="color:var(--success)"></i>
            <span style="color:var(--text-muted)">التكلفة التقديرية للإصلاح:</span>
            <span style="font-family:'Space Grotesk';font-weight:700;color:#fff">
                ${{ number_format($result['cost_min']) }} — ${{ number_format($result['cost_max']) }}
            </span>
        </div>
        @endif

        {{-- Repair Steps (collapsible) --}}
        @if(!empty($result['repair_steps']))
        <details style="margin-bottom:12px">
            <summary style="cursor:pointer;font-size:13px;font-weight:700;color:var(--primary);
                            list-style:none;display:flex;align-items:center;gap:6px;margin-bottom:8px">
                <i class="bi bi-wrench-adjustable"></i> خطوات الإصلاح المقترحة
                <i class="bi bi-chevron-down" style="font-size:11px;margin-right:auto"></i>
            </summary>
            <div style="margin-top:8px">
                @foreach($result['repair_steps'] as $i => $step)
                <div class="repair-step">
                    <div class="step-num">{{ $i + 1 }}</div>
                    <div style="color:var(--text)">{{ $step }}</div>
                </div>
                @endforeach
            </div>
        </details>
        @endif

        {{-- Explanation (Why/How) --}}
        @if($result['explanation'])
        <details>
            <summary style="cursor:pointer;font-size:13px;font-weight:700;color:var(--text-muted);
                            list-style:none;display:flex;align-items:center;gap:6px">
                <i class="bi bi-info-circle"></i> كيف توصّل النظام لهذا التشخيص؟
            </summary>
            <div class="explanation-box mt-2">
                {{ $result['explanation'] }}
            </div>
        </details>
        @endif

    </div>
</div>

@endforeach
</div>
@endif

{{-- Disclaimer --}}
<div style="margin-top:24px;padding:14px 18px;background:rgba(245,158,11,.06);
            border:1px solid rgba(245,158,11,.2);border-radius:10px;
            font-size:13px;color:var(--text-muted);display:flex;gap:10px;align-items:flex-start">
    <i class="bi bi-exclamation-triangle" style="color:#f59e0b;flex-shrink:0;margin-top:2px"></i>
    <span>
        هذا النظام هو <strong style="color:var(--text)">أداة مساعدة فقط</strong> ولا يُغني عن تشخيص متخصص من ميكانيكي محترف.
        يُنصح دائماً بمراجعة ورشة متخصصة قبل إجراء أي إصلاح.
    </span>
</div>

@endsection