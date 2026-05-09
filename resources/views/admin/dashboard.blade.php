@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')

{{-- ── Topbar ──────────────────────────────────────────────── --}}
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-speedometer2 me-2" style="color:var(--primary)"></i>
            لوحة التحكم
        </div>
        <div class="topbar-subtitle">
            {{ now()->locale('ar')->translatedFormat('l، d F Y') }}
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('diagnosis.index') }}" class="btn-primary-custom" style="text-decoration:none;display:flex;align-items:center;gap:6px;">
            <i class="bi bi-search-heart"></i> تشخيص جديد
        </a>
    </div>
</div>

{{-- ── KPI Cards ───────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    {{-- Total Diagnoses --}}
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(249,115,22,.25)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">إجمالي التشخيصات</span>
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(249,115,22,.15);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-activity" style="color:var(--primary)"></i>
                </div>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;color:#fff;line-height:1">
                {{ number_format($totalDiagnoses) }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                <span style="color:var(--success)"><i class="bi bi-arrow-up-short"></i>{{ $todayDiagnoses }}</span> اليوم
            </div>
        </div>
    </div>

    {{-- Total Faults --}}
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(239,68,68,.25)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">الأعطال المعرّفة</span>
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(239,68,68,.12);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-exclamation-triangle" style="color:#ef4444"></i>
                </div>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;color:#fff;line-height:1">
                {{ $totalFaults }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">في قاعدة المعرفة</div>
        </div>
    </div>

    {{-- Total Symptoms --}}
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(6,182,212,.25)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">الأعراض المعرّفة</span>
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(6,182,212,.12);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-ui-checks" style="color:var(--accent)"></i>
                </div>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;color:#fff;line-height:1">
                {{ $totalSymptoms }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">{{ $totalRules }} قاعدة استدلال</div>
        </div>
    </div>

    {{-- Avg CF --}}
    <div class="col-6 col-md-3">
        <div class="card-dark" style="border-color:rgba(34,197,94,.25)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">متوسط الثقة</span>
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(34,197,94,.12);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-shield-check" style="color:var(--success)"></i>
                </div>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;color:#fff;line-height:1">
                {{ number_format(($avgCF ?? 0) * 100, 1) }}<span style="font-size:16px;color:var(--text-muted)">%</span>
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">Certainty Factor</div>
        </div>
    </div>

</div>

{{-- ── Charts Row ────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    {{-- Daily Diagnoses Chart --}}
    <div class="col-12 col-lg-7">
        <div class="card-dark" style="height:100%">
            <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:16px">
                <i class="bi bi-bar-chart-line me-2" style="color:var(--primary)"></i>
                التشخيصات اليومية (آخر 14 يوم)
            </div>
            <canvas id="dailyChart" style="max-height:220px"></canvas>
        </div>
    </div>

    {{-- Top Faults Doughnut --}}
    <div class="col-12 col-lg-5">
        <div class="card-dark" style="height:100%">
            <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:16px">
                <i class="bi bi-pie-chart me-2" style="color:var(--accent)"></i>
                الأعطال الأكثر تشخيصاً
            </div>
            @if($topFaults->isEmpty())
                <div style="text-align:center;color:var(--text-muted);padding:40px 0;font-size:14px">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                    لا توجد بيانات بعد
                </div>
            @else
                <canvas id="faultsChart" style="max-height:220px"></canvas>
            @endif
        </div>
    </div>

</div>

{{-- ── Bottom Row ────────────────────────────────────────── --}}
<div class="row g-3">

    {{-- Recent Logs --}}
    <div class="col-12 col-lg-8">
        <div class="card-dark">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div style="font-size:15px;font-weight:700;color:#fff">
                    <i class="bi bi-clock-history me-2" style="color:var(--primary)"></i>
                    آخر التشخيصات
                </div>
                <a href="{{ route('admin.rules.index') }}"
                   style="font-size:12px;color:var(--primary);text-decoration:none">
                    عرض الكل <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            @if($recentLogs->isEmpty())
                <div style="text-align:center;color:var(--text-muted);padding:30px;font-size:14px">
                    <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:6px"></i>
                    لا توجد تشخيصات بعد
                </div>
            @else
            <div style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;font-size:13px">
                    <thead>
                        <tr style="border-bottom:1px solid var(--border)">
                            <th style="padding:8px 4px;color:var(--text-muted);font-weight:600;text-align:right">#</th>
                            <th style="padding:8px 4px;color:var(--text-muted);font-weight:600;text-align:right">المستخدم</th>
                            <th style="padding:8px 4px;color:var(--text-muted);font-weight:600;text-align:right">العطل الرئيسي</th>
                            <th style="padding:8px 4px;color:var(--text-muted);font-weight:600;text-align:right">الثقة</th>
                            <th style="padding:8px 4px;color:var(--text-muted);font-weight:600;text-align:right">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLogs as $log)
                        <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                            <td style="padding:10px 4px;color:var(--text-muted)">{{ $log->id }}</td>
                            <td style="padding:10px 4px">
                                {{ $log->user?->name ?? '<span style="color:var(--text-muted)">زائر</span>' }}
                            </td>
                            <td style="padding:10px 4px;font-weight:600;color:#fff">
                                {{ $log->top_fault_name ?? '—' }}
                            </td>
                            <td style="padding:10px 4px">
                                @if($log->top_cf)
                                    <span style="font-family:'Space Grotesk';font-size:13px;
                                        color:{{ $log->top_cf >= 0.8 ? '#22c55e' : ($log->top_cf >= 0.5 ? '#f59e0b' : '#ef4444') }}">
                                        {{ number_format($log->top_cf * 100, 1) }}%
                                    </span>
                                @else —
                                @endif
                            </td>
                            <td style="padding:10px 4px;color:var(--text-muted)">
                                {{ $log->created_at->diffForHumans() }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="col-12 col-lg-4">
        <div class="card-dark">
            <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:16px">
                <i class="bi bi-lightning me-2" style="color:var(--accent)"></i>
                روابط سريعة
            </div>

            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.symptoms.create') }}"
                   style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                          background:rgba(255,255,255,.03);border:1px solid var(--border);
                          border-radius:10px;color:var(--text);text-decoration:none;
                          transition:all .2s;font-size:14px"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                   onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)'">
                    <i class="bi bi-plus-circle" style="font-size:18px"></i>
                    إضافة عرض جديد
                </a>
                <a href="{{ route('admin.faults.create') }}"
                   style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                          background:rgba(255,255,255,.03);border:1px solid var(--border);
                          border-radius:10px;color:var(--text);text-decoration:none;
                          transition:all .2s;font-size:14px"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                   onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)'">
                    <i class="bi bi-exclamation-diamond" style="font-size:18px"></i>
                    إضافة عطل جديد
                </a>
                <a href="{{ route('admin.rules.create') }}"
                   style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                          background:rgba(255,255,255,.03);border:1px solid var(--border);
                          border-radius:10px;color:var(--text);text-decoration:none;
                          transition:all .2s;font-size:14px"
                   onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'"
                   onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)'">
                    <i class="bi bi-diagram-3" style="font-size:18px"></i>
                    إضافة قاعدة استدلال
                </a>
                <a href="{{ route('diagnosis.index') }}"
                   style="display:flex;align-items:center;gap:10px;padding:12px 14px;
                          background:rgba(249,115,22,.08);border:1px solid rgba(249,115,22,.25);
                          border-radius:10px;color:var(--primary);text-decoration:none;
                          transition:all .2s;font-size:14px;font-weight:600"
                   onmouseover="this.style.background='rgba(249,115,22,.15)'"
                   onmouseout="this.style.background='rgba(249,115,22,.08)'">
                    <i class="bi bi-search-heart" style="font-size:18px"></i>
                    تشخيص سيارة الآن
                </a>
            </div>
        </div>

        {{-- Severity Breakdown --}}
        <div class="card-dark mt-3">
            <div style="font-size:15px;font-weight:700;color:#fff;margin-bottom:14px">
                <i class="bi bi-bar-chart-steps me-2" style="color:var(--warning)"></i>
                توزيع خطورة الأعطال
            </div>
            @php
                $sevMap = [
                    'low'      => ['label'=>'منخفض',    'color'=>'#22c55e'],
                    'medium'   => ['label'=>'متوسط',    'color'=>'#f59e0b'],
                    'high'     => ['label'=>'مرتفع',    'color'=>'#ef4444'],
                    'critical' => ['label'=>'حرج جداً', 'color'=>'#fca5a5'],
                ];
                $sevTotal = $severityStats->sum('count') ?: 1;
            @endphp
            @foreach($sevMap as $key => $sev)
            @php $count = $severityStats[$key]->count ?? 0; $pct = round($count/$sevTotal*100); @endphp
            <div class="mb-2">
                <div class="d-flex justify-content-between" style="font-size:12px;margin-bottom:4px">
                    <span style="color:var(--text-muted)">{{ $sev['label'] }}</span>
                    <span style="font-family:'Space Grotesk';color:{{ $sev['color'] }}">{{ $count }}</span>
                </div>
                <div style="height:6px;background:rgba(255,255,255,.06);border-radius:3px">
                    <div style="height:6px;border-radius:3px;background:{{ $sev['color'] }};width:{{ $pct }}%;transition:width .6s ease"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#94a3b8';
Chart.defaults.font.family = "'Space Grotesk', 'Tajawal', sans-serif";

// ── Daily Diagnoses Bar Chart ──────────────────────────────
const dailyCtx = document.getElementById('dailyChart').getContext('2d');

const gradient = dailyCtx.createLinearGradient(0, 0, 0, 220);
gradient.addColorStop(0, 'rgba(249,115,22,0.8)');
gradient.addColorStop(1, 'rgba(249,115,22,0.1)');

new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: @json($chartDates),
        datasets: [{
            label: 'تشخيصات',
            data: @json($chartCounts),
            backgroundColor: gradient,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,.05)' }, ticks: { font: { size: 11 } } },
            y: { grid: { color: 'rgba(255,255,255,.05)' }, ticks: { font: { size: 11 }, precision: 0 }, beginAtZero: true }
        }
    }
});

// ── Top Faults Doughnut Chart ──────────────────────────────
@if($topFaults->isNotEmpty())
const faultsCtx = document.getElementById('faultsChart').getContext('2d');
new Chart(faultsCtx, {
    type: 'doughnut',
    data: {
        labels: @json($topFaults->pluck('top_fault_name')),
        datasets: [{
            data: @json($topFaults->pluck('count')),
            backgroundColor: [
                '#f97316','#06b6d4','#22c55e','#f59e0b',
                '#ef4444','#8b5cf6','#ec4899','#64748b'
            ],
            borderWidth: 2,
            borderColor: '#111827',
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 11 }, padding: 10, boxWidth: 12 }
            }
        }
    }
});
@endif
</script>
@endpush