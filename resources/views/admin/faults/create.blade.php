@extends('layouts.app')
@section('title', isset($symptom) ? 'تعديل عرض' : 'إضافة عرض جديد')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-{{ isset($symptom) ? 'pencil' : 'plus-circle' }} me-2" style="color:var(--primary)"></i>
            {{ isset($symptom) ? 'تعديل: ' . $symptom->name_ar : 'إضافة عرض جديد' }}
        </div>
    </div>
    <a href="{{ route('admin.symptoms.index') }}"
       style="color:var(--text-muted);text-decoration:none;font-size:14px;display:flex;align-items:center;gap:4px">
        <i class="bi bi-arrow-right"></i> العودة
    </a>
</div>

<div class="card-dark" style="max-width:640px">
    <form method="POST"
          action="{{ isset($symptom) ? route('admin.symptoms.update', $symptom) : route('admin.symptoms.store') }}">
        @csrf
        @if(isset($symptom)) @method('PUT') @endif

        <div class="row g-3">

            {{-- Name AR --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    الاسم بالعربية <span style="color:#ef4444">*</span>
                </label>
                <input type="text" name="name_ar"
                       value="{{ old('name_ar', $symptom->name_ar ?? '') }}"
                       required
                       style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);
                              color:var(--text);border-radius:10px;padding:10px 14px;
                              font-family:'Tajawal';font-size:14px;outline:none"
                       placeholder="مثال: ارتفاع درجة حرارة المحرك">
                @error('name_ar')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            {{-- Name EN --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    الاسم بالإنجليزية
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $symptom->name ?? '') }}"
                       dir="ltr"
                       style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);
                              color:var(--text);border-radius:10px;padding:10px 14px;
                              font-family:'Space Grotesk';font-size:14px;outline:none"
                       placeholder="e.g. Engine Overheating">
            </div>

            {{-- Category --}}
            <div class="col-12 col-md-6">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    التصنيف <span style="color:#ef4444">*</span>
                </label>
                <select name="category" required
                        style="width:100%;background:var(--surface2);border:1px solid var(--border);
                               color:var(--text);border-radius:10px;padding:10px 14px;
                               font-family:'Tajawal';font-size:14px;outline:none">
                    @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ old('category', $symptom->category ?? '') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Icon --}}
            <div class="col-12 col-md-6">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    Bootstrap Icon Class
                </label>
                <input type="text" name="icon"
                       value="{{ old('icon', $symptom->icon ?? 'bi bi-tools') }}"
                       dir="ltr"
                       style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);
                              color:var(--text);border-radius:10px;padding:10px 14px;
                              font-family:'Space Grotesk';font-size:14px;outline:none"
                       placeholder="bi bi-engine">
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px">
                    راجع <a href="https://icons.getbootstrap.com" target="_blank" style="color:var(--accent)">icons.getbootstrap.com</a>
                </div>
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    وصف (اختياري)
                </label>
                <textarea name="description" rows="3"
                          style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);
                                 color:var(--text);border-radius:10px;padding:10px 14px;
                                 font-family:'Tajawal';font-size:14px;outline:none;resize:vertical"
                          placeholder="وصف مختصر للعرض...">{{ old('description', $symptom->description ?? '') }}</textarea>
            </div>

            {{-- Is Active --}}
            <div class="col-12">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;color:var(--text)">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $symptom->is_active ?? true) ? 'checked' : '' }}
                           style="width:18px;height:18px;accent-color:var(--primary)">
                    نشط (يظهر في صفحة التشخيص)
                </label>
            </div>

            {{-- Submit --}}
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn-primary-custom" style="display:flex;align-items:center;gap:6px">
                    <i class="bi bi-check-lg"></i>
                    {{ isset($symptom) ? 'حفظ التعديلات' : 'إضافة العرض' }}
                </button>
                <a href="{{ route('admin.symptoms.index') }}"
                   style="padding:10px 20px;border-radius:10px;background:rgba(255,255,255,.05);
                          color:var(--text-muted);text-decoration:none;font-size:14px;font-weight:600">
                    إلغاء
                </a>
            </div>

        </div>
    </form>
</div>
@endsection