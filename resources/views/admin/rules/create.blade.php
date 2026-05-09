@extends('layouts.app')
@section('title', isset($rule) ? 'تعديل قاعدة' : 'إضافة قاعدة استدلال')

@section('content')
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-diagram-3 me-2" style="color:var(--accent)"></i>
            {{ isset($rule) ? 'تعديل القاعدة #' . $rule->id : 'إضافة قاعدة استدلال' }}
        </div>
        <div class="topbar-subtitle">
            IF [الأعراض] → THEN [العطل] (CF)
        </div>
    </div>
    <a href="{{ route('admin.rules.index') }}"
       style="color:var(--text-muted);text-decoration:none;font-size:14px;display:flex;align-items:center;gap:4px">
        <i class="bi bi-arrow-right"></i> العودة
    </a>
</div>

{{-- Rule builder hint --}}
<div style="background:rgba(6,182,212,.07);border:1px solid rgba(6,182,212,.2);border-radius:10px;
            padding:14px 18px;margin-bottom:20px;font-size:13px;color:var(--text-muted);max-width:800px">
    <i class="bi bi-info-circle me-2" style="color:var(--accent)"></i>
    القاعدة تعني: <strong style="color:#fff">إذا</strong> كانت الأعراض المحددة موجودة
    (<strong style="color:#f59e0b">AND</strong> = كلها معاً، <strong style="color:#8b5cf6">OR</strong> = أي منها)
    <strong style="color:#fff">→ فإن</strong> العطل محتمل بدرجة ثقة CF.
</div>

<div class="card-dark" style="max-width:800px">
    <form method="POST"
          action="{{ isset($rule) ? route('admin.rules.update', $rule) : route('admin.rules.store') }}">
        @csrf
        @if(isset($rule)) @method('PUT') @endif

        <div class="row g-3">

            {{-- Name (optional) --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">اسم القاعدة (اختياري)</label>
                <input type="text" name="name"
                       value="{{ old('name', $rule->name ?? '') }}"
                       style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:10px 14px;font-family:'Tajawal';font-size:14px;outline:none"
                       placeholder="مثال: قاعدة الثرموستات المحترق">
            </div>

            {{-- Symptoms (IF) --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:10px;display:block">
                    <i class="bi bi-check2-square me-1" style="color:var(--accent)"></i>
                    الأعراض (IF) *
                </label>
                <div style="background:rgba(255,255,255,.02);border:1px solid var(--border);
                            border-radius:10px;padding:14px;max-height:320px;overflow-y:auto">
                    @foreach($symptoms as $sym)
                    <label style="display:flex;align-items:center;gap:10px;padding:8px 4px;
                                  border-bottom:1px solid rgba(255,255,255,.04);cursor:pointer">
                        <input type="checkbox"
                               name="condition_symptom_ids[]"
                               value="{{ $sym->id }}"
                               {{ in_array($sym->id, old('condition_symptom_ids', $rule->condition_symptom_ids ?? [])) ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:var(--primary);flex-shrink:0">
                        <span style="flex:1;font-size:13px;color:var(--text)">
                            {{ $sym->name_ar }}
                        </span>
                        <span style="font-size:11px;color:var(--text-muted);background:rgba(255,255,255,.04);
                                     padding:2px 8px;border-radius:12px">
                            {{ $sym->category_label }}
                        </span>
                    </label>
                    @endforeach
                </div>
                @error('condition_symptom_ids')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            {{-- Logic --}}
            <div class="col-12 col-md-4">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">منطق الربط *</label>
                <select name="logic" required
                        style="width:100%;background:var(--surface2);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:10px 14px;font-family:'Tajawal';font-size:14px;outline:none">
                    <option value="AND" {{ old('logic', $rule->logic ?? 'AND') === 'AND' ? 'selected' : '' }}>
                        AND — كل الأعراض مطلوبة
                    </option>
                    <option value="OR" {{ old('logic', $rule->logic ?? '') === 'OR' ? 'selected' : '' }}>
                        OR — يكفي أي عرض
                    </option>
                </select>
            </div>

            {{-- Fault (THEN) --}}
            <div class="col-12 col-md-4">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">العطل (THEN) *</label>
                <select name="fault_id" required
                        style="width:100%;background:var(--surface2);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:10px 14px;font-family:'Tajawal';font-size:14px;outline:none">
                    <option value="">-- اختر العطل --</option>
                    @foreach($faults as $fault)
                    <option value="{{ $fault->id }}"
                        {{ old('fault_id', $rule->fault_id ?? '') == $fault->id ? 'selected' : '' }}>
                        {{ $fault->name_ar }}
                    </option>
                    @endforeach
                </select>
                @error('fault_id')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            {{-- CF --}}
            <div class="col-12 col-md-4">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">
                    Certainty Factor (0 → 1) *
                </label>
                <div style="position:relative">
                    <input type="number" name="cf"
                           value="{{ old('cf', $rule->cf ?? 0.8) }}"
                           min="0" max="1" step="0.01"
                           required dir="ltr"
                           id="cfInput"
                           style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:10px 14px;font-family:'Space Grotesk';font-size:14px;outline:none">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px">
                    0 = غير محتمل، 1 = يقين تام
                </div>
            </div>

            {{-- CF Visual Slider --}}
            <div class="col-12">
                <input type="range" min="0" max="1" step="0.01"
                       id="cfSlider"
                       value="{{ old('cf', $rule->cf ?? 0.8) }}"
                       style="width:100%;accent-color:var(--primary)">
                <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--text-muted)">
                    <span>0%</span>
                    <span id="cfLabel" style="color:var(--primary);font-weight:700;font-family:'Space Grotesk'">
                        {{ number_format(($rule->cf ?? 0.8) * 100) }}%
                    </span>
                    <span>100%</span>
                </div>
            </div>

            {{-- Notes --}}
            <div class="col-12">
                <label style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;display:block">ملاحظات</label>
                <textarea name="notes" rows="2"
                          style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:10px 14px;font-family:'Tajawal';font-size:14px;outline:none;resize:vertical"
                          placeholder="ملاحظات حول هذه القاعدة...">{{ old('notes', $rule->notes ?? '') }}</textarea>
            </div>

            {{-- Active --}}
            <div class="col-12">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;color:var(--text)">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $rule->is_active ?? true) ? 'checked' : '' }}
                           style="width:18px;height:18px;accent-color:var(--primary)">
                    تفعيل هذه القاعدة في محرك الاستدلال
                </label>
            </div>

            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn-primary-custom" style="display:flex;align-items:center;gap:6px">
                    <i class="bi bi-check-lg"></i>
                    {{ isset($rule) ? 'حفظ التعديلات' : 'إضافة القاعدة' }}
                </button>
                <a href="{{ route('admin.rules.index') }}"
                   style="padding:10px 20px;border-radius:10px;background:rgba(255,255,255,.05);color:var(--text-muted);text-decoration:none;font-size:14px;font-weight:600">
                    إلغاء
                </a>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const slider   = document.getElementById('cfSlider');
    const cfInput  = document.getElementById('cfInput');
    const cfLabel  = document.getElementById('cfLabel');

    slider.addEventListener('input', () => {
        cfInput.value = slider.value;
        cfLabel.textContent = Math.round(slider.value * 100) + '%';
    });
    cfInput.addEventListener('input', () => {
        slider.value = cfInput.value;
        cfLabel.textContent = Math.round(cfInput.value * 100) + '%';
    });
</script>
@endpush