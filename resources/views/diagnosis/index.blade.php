@extends('layouts.app')

@section('title', 'تشخيص عطل السيارة')

@push('styles')
<style>
    .symptom-category-tab {
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--text-muted);
        transition: all .2s;
        white-space: nowrap;
    }
    .symptom-category-tab.active,
    .symptom-category-tab:hover {
        background: rgba(249,115,22,.15);
        border-color: var(--primary);
        color: var(--primary);
    }

    .symptom-card {
        background: var(--surface2);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 14px 16px;
        cursor: pointer;
        transition: all .2s;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: var(--text-muted);
        user-select: none;
    }
    .symptom-card:hover {
        border-color: rgba(249,115,22,.4);
        color: var(--text);
    }
    .symptom-card.selected {
        border-color: var(--primary);
        background: rgba(249,115,22,.1);
        color: #fff;
    }
    .symptom-card .check-icon {
        width: 20px; height: 20px;
        border-radius: 50%;
        border: 2px solid currentColor;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
        transition: all .2s;
    }
    .symptom-card.selected .check-icon {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .selected-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(249,115,22,.15);
        border: 1px solid rgba(249,115,22,.3);
        color: var(--primary);
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .selected-badge .remove-btn {
        cursor: pointer;
        opacity: .7;
        transition: opacity .15s;
    }
    .selected-badge .remove-btn:hover { opacity: 1; }

    #diagnoseBtn {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 999;
        display: none;
        padding: 14px 40px;
        font-size: 16px;
        border-radius: 50px;
        box-shadow: 0 8px 32px rgba(249,115,22,.5);
        white-space: nowrap;
    }
    #diagnoseBtn.visible { display: flex; align-items: center; gap: 8px; }
</style>
@endpush

@section('content')

{{-- Topbar --}}
<div class="topbar">
    <div>
        <div class="topbar-title">
            <i class="bi bi-search-heart me-2" style="color:var(--primary)"></i>
            تشخيص عطل السيارة
        </div>
        <div class="topbar-subtitle">
            اختر الأعراض التي تلاحظها في سيارتك، وسيقترح النظام الأعطال المحتملة
        </div>
    </div>
    <div id="selectedCount"
         style="font-family:'Space Grotesk';font-size:13px;color:var(--text-muted);
                background:var(--surface2);padding:8px 16px;border-radius:8px;
                border:1px solid var(--border)">
        0 أعراض مختارة
    </div>
</div>

{{-- Search + Category Filter --}}
<div class="card-dark mb-3">
    <div class="d-flex flex-column flex-md-row gap-3 align-items-start align-items-md-center">
        <div style="flex:1;position:relative">
            <i class="bi bi-search" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-muted)"></i>
            <input id="searchInput" type="text" placeholder="ابحث عن عرض..."
                   style="width:100%;background:rgba(255,255,255,.04);border:1px solid var(--border);
                          color:var(--text);border-radius:10px;padding:10px 40px 10px 14px;
                          font-family:'Tajawal';font-size:14px;outline:none;transition:border-color .2s"
                   onfocus="this.style.borderColor='var(--primary)'"
                   onblur="this.style.borderColor='var(--border)'">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;overflow-x:auto;padding-bottom:4px" id="categoryTabs">
            <button class="symptom-category-tab active" data-cat="all">الكل</button>
            @foreach($categories as $key => $label)
                @if($symptoms->has($key))
                    <button class="symptom-category-tab" data-cat="{{ $key }}">{{ $label }}</button>
                @endif
            @endforeach
        </div>
    </div>
</div>

{{-- Selected Symptoms Bar --}}
<div id="selectedBar" style="display:none;margin-bottom:16px">
    <div class="card-dark" style="padding:14px 18px">
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;font-weight:600">
            الأعراض المختارة:
        </div>
        <div id="selectedBadges" style="display:flex;flex-wrap:wrap;gap:6px"></div>
    </div>
</div>

{{-- Symptoms Grid --}}
<form id="diagnosisForm" method="POST" action="{{ route('diagnosis.run') }}">
    @csrf
    <div id="symptomsGrid">
        @foreach($symptoms as $category => $group)
        <div class="category-section mb-4" data-category="{{ $category }}">
            <div style="font-size:13px;font-weight:700;color:var(--text-muted);
                        text-transform:uppercase;letter-spacing:1px;margin-bottom:12px;
                        display:flex;align-items:center;gap:8px">
                <span style="width:3px;height:14px;background:var(--primary);border-radius:2px;display:inline-block"></span>
                {{ $categories[$category] ?? $category }}
                <span style="font-family:'Space Grotesk';font-size:11px;background:rgba(255,255,255,.06);
                              padding:2px 8px;border-radius:4px;color:var(--text-muted)">
                    {{ $group->count() }}
                </span>
            </div>
            <div class="row g-2">
                @foreach($group as $symptom)
                <div class="col-12 col-md-6 col-xl-4 symptom-item" data-category="{{ $category }}"
                     data-name="{{ mb_strtolower($symptom->name_ar) }}">
                    <input type="checkbox" name="symptom_ids[]" value="{{ $symptom->id }}"
                           id="sym_{{ $symptom->id }}" class="d-none symptom-checkbox"
                           data-name="{{ $symptom->name_ar }}">
                    <label for="sym_{{ $symptom->id }}" class="symptom-card w-100">
                        <div class="check-icon"><i class="bi bi-check"></i></div>
                        <i class="{{ $symptom->icon ?: 'bi bi-tools' }}" style="font-size:16px;flex-shrink:0"></i>
                        <span>{{ $symptom->name_ar }}</span>
                    </label>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        @if($symptoms->isEmpty())
        <div style="text-align:center;padding:60px;color:var(--text-muted)">
            <i class="bi bi-inbox" style="font-size:40px;display:block;margin-bottom:12px"></i>
            <div style="font-size:16px">لا توجد أعراض في قاعدة البيانات بعد</div>
            @auth
            <a href="{{ route('admin.symptoms.create') }}" class="btn-primary-custom mt-3"
               style="display:inline-block;text-decoration:none">
                إضافة أعراض
            </a>
            @endauth
        </div>
        @endif
    </div>
</form>

{{-- Floating Diagnose Button --}}
<button id="diagnoseBtn" class="btn-primary-custom"
        onclick="document.getElementById('diagnosisForm').submit()">
    <i class="bi bi-cpu"></i>
    تشخيص الآن
    <span id="btnCount"
          style="background:rgba(255,255,255,.2);padding:2px 8px;border-radius:20px;
                 font-family:'Space Grotesk'">0</span>
</button>

@endsection

@push('scripts')
<script>
    const checkboxes       = document.querySelectorAll('.symptom-checkbox');
    const selectedCountEl  = document.getElementById('selectedCount');
    const selectedBar      = document.getElementById('selectedBar');
    const selectedBadges   = document.getElementById('selectedBadges');
    const diagnoseBtn      = document.getElementById('diagnoseBtn');
    const btnCount         = document.getElementById('btnCount');
    const searchInput      = document.getElementById('searchInput');
    const categoryTabs     = document.querySelectorAll('.symptom-category-tab');
    const symptomItems     = document.querySelectorAll('.symptom-item');
    const categorySections = document.querySelectorAll('.category-section');

    let selected = {};

    function updateUI() {
        const count = Object.keys(selected).length;

        selectedCountEl.textContent = count + ' أعراض مختارة';
        btnCount.textContent = count;

        if (count > 0) {
            diagnoseBtn.classList.add('visible');
            selectedBar.style.display = 'block';
        } else {
            diagnoseBtn.classList.remove('visible');
            selectedBar.style.display = 'none';
        }

        // Render badges
        selectedBadges.innerHTML = '';
        Object.entries(selected).forEach(([id, name]) => {
            const badge = document.createElement('span');
            badge.className = 'selected-badge';
            badge.innerHTML = `${name} <span class="remove-btn" data-id="${id}">✕</span>`;
            badge.querySelector('.remove-btn').addEventListener('click', () => {
                document.getElementById('sym_' + id).checked = false;
                document.getElementById('sym_' + id).closest('label').classList.remove('selected');
                delete selected[id];
                updateUI();
            });
            selectedBadges.appendChild(badge);
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const label = document.querySelector(`label[for="${this.id}"]`);
            if (this.checked) {
                label.classList.add('selected');
                selected[this.value] = this.dataset.name;
            } else {
                label.classList.remove('selected');
                delete selected[this.value];
            }
            updateUI();
        });
    });

    // Category filter
    let activeCategory = 'all';
    categoryTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            categoryTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            activeCategory = tab.dataset.cat;
            filterSymptoms();
        });
    });

    // Search filter
    searchInput.addEventListener('input', filterSymptoms);

    function filterSymptoms() {
        const query = searchInput.value.trim().toLowerCase();

        categorySections.forEach(section => {
            const cat = section.dataset.category;
            const items = section.querySelectorAll('.symptom-item');
            let visibleCount = 0;

            items.forEach(item => {
                const matchCat  = activeCategory === 'all' || item.dataset.category === activeCategory;
                const matchName = !query || item.dataset.name.includes(query);
                const show = matchCat && matchName;
                item.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            section.style.display = visibleCount === 0 ? 'none' : '';
        });
    }
</script>
@endpush