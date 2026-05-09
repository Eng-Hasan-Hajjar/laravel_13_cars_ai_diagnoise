@extends('layouts.app')
@section('title', 'إدارة الأعطال')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title"><i class="bi bi-exclamation-triangle me-2" style="color:#ef4444"></i>الأعطال</div>
        <div class="topbar-subtitle">قاعدة الأعطال الميكانيكية المعرّفة في النظام</div>
    </div>
    <a href="{{ route('admin.faults.create') }}" class="btn-primary-custom" style="text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> إضافة عطل
    </a>
</div>

<div class="card-dark">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead>
                <tr style="border-bottom:1px solid var(--border)">
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">العطل</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">التصنيف</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الخطورة</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الأعراض</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faults as $fault)
                <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                    <td style="padding:12px 8px">
                        <div style="font-weight:700;color:#fff">{{ $fault->name_ar }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $fault->name }}</div>
                    </td>
                    <td style="padding:12px 8px">
                        <span style="background:rgba(255,255,255,.05);color:var(--text-muted);
                                     padding:3px 10px;border-radius:20px;font-size:12px">
                            {{ $fault->category }}
                        </span>
                    </td>
                    <td style="padding:12px 8px">
                        <span class="badge-severity-{{ $fault->severity }}"
                              style="font-size:11px;padding:3px 10px;border-radius:20px;font-weight:600">
                            {{ $fault->severity_label }}
                        </span>
                    </td>
                    <td style="padding:12px 8px;font-family:'Space Grotesk';font-weight:600;color:var(--accent)">
                        {{ $fault->symptoms_count }}
                    </td>
                    <td style="padding:12px 8px">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.faults.edit', $fault) }}"
                               style="background:rgba(6,182,212,.1);color:#06b6d4;border:none;
                                      padding:6px 12px;border-radius:6px;font-size:12px;
                                      text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                            <form method="POST" action="{{ route('admin.faults.destroy', $fault) }}"
                                  onsubmit="return confirm('حذف هذا العطل؟')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:rgba(239,68,68,.1);color:#ef4444;border:none;
                                               padding:6px 12px;border-radius:6px;font-size:12px;cursor:pointer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">
                        لا توجد أعطال بعد
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $faults->links() }}</div>
</div>
@endsection