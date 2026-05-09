# 🚗 Car Fault Diagnosis Expert System
## نظام تشخيص أعطال السيارات الذكي

---

## 📁 هيكل الملفات المُنشأة

```
car-diagnosis/
├── migrations/
│   ├── 2024_01_01_000001_create_symptoms_table.php
│   ├── 2024_01_01_000002_create_faults_table.php
│   ├── 2024_01_01_000003_create_rules_table.php
│   ├── 2024_01_01_000004_create_fault_symptom_table.php
│   └── 2024_01_01_000005_create_diagnosis_logs_table.php
│
├── app/
│   ├── Models/
│   │   ├── Symptom.php
│   │   ├── Fault.php
│   │   ├── Rule.php
│   │   └── DiagnosisLog.php
│   ├── Services/
│   │   └── InferenceEngine.php         ← محرك الاستدلال (Forward Chaining + CF)
│   └── Http/Controllers/
│       ├── DiagnosisController.php
│       └── Admin/
│           ├── DashboardController.php
│           ├── SymptomController.php
│           ├── FaultController.php
│           └── RuleController.php
│
├── routes/web.php
│
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php               ← التخطيط الرئيسي (sidebar داكن)
│   │   └── guest.blade.php             ← تخطيط صفحات الضيف
│   ├── auth/
│   │   └── login.blade.php             ← صفحة تسجيل الدخول
│   ├── diagnosis/
│   │   ├── index.blade.php             ← اختيار الأعراض
│   │   ├── result.blade.php            ← نتائج التشخيص
│   │   └── history.blade.php           ← سجل التشخيصات
│   └── admin/
│       ├── dashboard.blade.php         ← لوحة التحكم
│       ├── symptoms/
│       │   ├── index.blade.php
│       │   └── create.blade.php        ← يُستخدم للإنشاء والتعديل
│       ├── faults/
│       │   ├── index.blade.php
│       │   └── create.blade.php
│       └── rules/
│           ├── index.blade.php
│           └── create.blade.php
│
└── database/seeders/
    └── CarDiagnosisSeeder.php          ← بيانات حقيقية: 33 عرض، 8 أعطال، 15 قاعدة
```

---

## 🚀 خطوات التنصيب

### 1. نسخ الملفات
انسخ كل ملف إلى المسار الصحيح في مشروع Laravel الخاص بك.

### 2. قواعد البيانات
```bash
php artisan migrate
php artisan db:seed --class=CarDiagnosisSeeder
```

### 3. ملف Edit (يستخدم نفس Create)
أنشئ الملفات التالية وضمّنها ببساطة:

**resources/views/admin/symptoms/edit.blade.php**
```php
@include('admin.symptoms.create')
```

**resources/views/admin/faults/edit.blade.php**
```php
@include('admin.faults.create')
```

**resources/views/admin/rules/edit.blade.php**
```php
@include('admin.rules.create')
```
(الـ views مكتوبة بالفعل بحيث تتعرف على متغير `$symptom / $fault / $rule` تلقائياً)

### 4. تسجيل الـ Service (اختياري في Laravel 11)
```php
// app/Providers/AppServiceProvider.php
use App\Services\InferenceEngine;

public function register(): void
{
    $this->app->singleton(InferenceEngine::class);
}
```

### 5. Routes
استبدل ملف `routes/web.php` بالملف المرفق.

### 6. Pagination Styling
أضف في AppServiceProvider:
```php
use Illuminate\Pagination\Paginator;

public function boot(): void
{
    Paginator::useBootstrapFive();
}
```

---

## ⚙️ كيف يعمل محرك الاستدلال؟

```
المستخدم يختار الأعراض
        ↓
InferenceEngine::diagnose($symptomIds)
        ↓
تحميل جميع القواعد النشطة من DB
        ↓
لكل قاعدة: rule->fires($selectedIds) ?
  - AND: يجب أن تكون جميع الأعراض موجودة
  - OR:  يكفي أي عرض واحد
        ↓
حساب CF المرجّح = rule.cf × (matched / required)
        ↓
دمج CFs للعطل نفسه: CF = a + b - a*b (MYCIN)
        ↓
ترتيب الأعطال تنازلياً حسب CF
        ↓
عرض النتائج + التفسير (Why/How)
```

---

## 🎨 التصميم

- **ثيم:** داكن احترافي (automotive theme)
- **ألوان:** برتقالي `#f97316` + سماوي `#06b6d4`
- **خطوط:** Tajawal (عربي) + Space Grotesk (أرقام)
- **Framework:** Bootstrap 5 RTL
- **Charts:** Chart.js 4

---

## 📊 البيانات الأولية (Seeder)

| | العدد |
|---|---|
| الأعراض | 33 |
| الأعطال | 8 |
| قواعد الاستدلال | 15 |

---

## 🔮 توسعات مستقبلية مقترحة

1. **API Mobile:** إضافة `/api/diagnosis` مع Laravel Sanctum
2. **Machine Learning:** تحليل سجلات التشخيص لتحسين CF تلقائياً
3. **OBD-II Integration:** استيراد رموز الأعطال من أجهزة الفحص
4. **تعدد اللغات:** Laravel Localization
5. **Notifications:** إشعارات للمدير عند تشخيصات خطرة (severity=critical)