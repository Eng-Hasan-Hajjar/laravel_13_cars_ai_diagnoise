@extends('layouts.app')
@section('title', 'قواعد الاستدلال')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title"><i class="bi bi-diagram-3 me-2" style="color:var(--accent)"></i>قواعد الاستدلال</div>
        <div class="topbar-subtitle">IF symptoms → THEN fault (Certainty Factor)</div>
    </div>
    <a href="{{ route('admin.rules.create') }}" class="btn-primary-custom" style="text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> إضافة قاعدة
    </a>
</div>

<div class="card-dark">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:13px">
            <thead>
                <tr style="border-bottom:1px solid var(--border)">
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">#</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الأعراض (IF)</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">المنطق</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">العطل (THEN)</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">CF</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الحالة</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rules as $rule)
                <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                    <td style="padding:12px 8px;color:var(--text-muted);font-family:'Space Grotesk'">{{ $rule->id }}</td>
                    <td style="padding:12px 8px;max-width:240px">
                        @php $syms = \App\Models\Symptom::whereIn('id', $rule->condition_symptom_ids ?? [])->pluck('name_ar'); @endphp
                        <div style="display:flex;flex-wrap:wrap;gap:4px">
                            @foreach($syms->take(3) as $s)
                            <span style="background:rgba(6,182,212,.1);color:#06b6d4;padding:2px 8px;border-radius:12px;font-size:11px">{{ $s }}</span>
                            @endforeach
                            @if($syms->count() > 3)
                            <span style="color:var(--text-muted);font-size:11px">+{{ $syms->count()-3 }}</span>
                            @endif
                        </div>
                    </td>
                    <td style="padding:12px 8px">
                        <span style="font-family:'Space Grotesk';font-size:11px;font-weight:700;
                                     background:rgba(255,255,255,.06);padding:3px 8px;border-radius:4px;
                                     color:{{ $rule->logic==='AND' ? '#f59e0b' : '#8b5cf6' }}">
                            {{ $rule->logic }}
                        </span>
                    </td>
                    <td style="padding:12px 8px;font-weight:600;color:#fff">{{ $rule->fault->name_ar ?? '—' }}</td>
                    <td style="padding:12px 8px">
                        @php $cf = $rule->cf; @endphp
                        <span style="font-family:'Space Grotesk';font-weight:700;font-size:14px;
                                     color:{{ $cf>=0.8 ? '#22c55e' : ($cf>=0.5 ? '#f59e0b' : '#ef4444') }}">
                            {{ number_format($cf * 100, 0) }}%
                        </span>
                    </td>
                    <td style="padding:12px 8px">
                        @if($rule->is_active)
                            <span style="color:#22c55e;font-size:12px"><i class="bi bi-circle-fill" style="font-size:8px"></i> نشط</span>
                        @else
                            <span style="color:#94a3b8;font-size:12px"><i class="bi bi-circle" style="font-size:8px"></i> معطّل</span>
                        @endif
                    </td>
                    <td style="padding:12px 8px">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.rules.edit', $rule) }}"
                               style="background:rgba(6,182,212,.1);color:#06b6d4;padding:6px 12px;border-radius:6px;font-size:12px;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                            <form method="POST" action="{{ route('admin.rules.destroy', $rule) }}"
                                  onsubmit="return confirm('حذف هذه القاعدة؟')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:rgba(239,68,68,.1);color:#ef4444;border:none;padding:6px 12px;border-radius:6px;font-size:12px;cursor:pointer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
                        لا توجد قواعد بعد — أضف قاعدتك الأولى
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $rules->links() }}</div>
</div>
@endsection