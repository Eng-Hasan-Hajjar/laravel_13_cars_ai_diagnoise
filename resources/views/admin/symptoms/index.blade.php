@extends('layouts.app')
@section('title', 'إدارة الأعراض')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title"><i class="bi bi-ui-checks me-2" style="color:var(--primary)"></i>الأعراض</div>
        <div class="topbar-subtitle">إدارة قاعدة الأعراض الميكانيكية</div>
    </div>
    <a href="{{ route('admin.symptoms.create') }}" class="btn-primary-custom" style="text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> إضافة عرض
    </a>
</div>

<div class="card-dark">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead>
                <tr style="border-bottom:1px solid var(--border)">
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">#</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الاسم بالعربية</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الاسم بالإنجليزية</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">التصنيف</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">الحالة</th>
                    <th style="padding:12px 8px;color:var(--text-muted);font-weight:600;text-align:right">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($symptoms as $symptom)
                <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                    <td style="padding:12px 8px;color:var(--text-muted);font-family:'Space Grotesk'">{{ $symptom->id }}</td>
                    <td style="padding:12px 8px;font-weight:600;color:#fff">{{ $symptom->name_ar }}</td>
                    <td style="padding:12px 8px;color:var(--text-muted)">{{ $symptom->name }}</td>
                    <td style="padding:12px 8px">
                        <span style="background:rgba(6,182,212,.1);color:#06b6d4;padding:3px 10px;border-radius:20px;font-size:12px">
                            {{ $symptom->category_label }}
                        </span>
                    </td>
                    <td style="padding:12px 8px">
                        @if($symptom->is_active)
                            <span style="color:#22c55e;font-size:12px"><i class="bi bi-circle-fill" style="font-size:8px"></i> نشط</span>
                        @else
                            <span style="color:#94a3b8;font-size:12px"><i class="bi bi-circle" style="font-size:8px"></i> معطّل</span>
                        @endif
                    </td>
                    <td style="padding:12px 8px">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.symptoms.edit', $symptom) }}"
                               style="background:rgba(6,182,212,.1);color:#06b6d4;border:none;
                                      padding:6px 12px;border-radius:6px;font-size:12px;
                                      text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                            <form method="POST" action="{{ route('admin.symptoms.destroy', $symptom) }}"
                                  onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:rgba(239,68,68,.1);color:#ef4444;border:none;
                                               padding:6px 12px;border-radius:6px;font-size:12px;cursor:pointer;
                                               display:inline-flex;align-items:center;gap:4px">
                                    <i class="bi bi-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">لا توجد أعراض بعد</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $symptoms->links() }}</div>
</div>
@endsection