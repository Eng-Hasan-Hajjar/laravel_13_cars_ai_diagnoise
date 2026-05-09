<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Symptom;
use App\Models\Fault;
use App\Models\Rule;

class CarDiagnosisSeeder extends Seeder
{
    public function run(): void
    {
        // ══════════════════════════════════════════════════════════════
        // تنظيف البيانات القديمة أولاً
        // ══════════════════════════════════════════════════════════════
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('rules')->truncate();
        DB::table('fault_symptom')->truncate();
        DB::table('faults')->truncate();
        DB::table('symptoms')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🗑️  تم تنظيف البيانات القديمة');

        // ══════════════════════════════════════════════════════════════
        // 1. الأعراض — 35 عرض ميكانيكي
        // ══════════════════════════════════════════════════════════════
        $symptomsData = [
            // المحرك
            ['id' =>  1, 'name' => 'Engine Overheating',          'name_ar' => 'ارتفاع حرارة المحرك',          'category' => 'engine',        'icon' => 'bi bi-thermometer-high'],
            ['id' =>  2, 'name' => 'Oil Pressure Warning Light',  'name_ar' => 'ضوء تحذير ضغط الزيت',          'category' => 'engine',        'icon' => 'bi bi-exclamation-diamond'],
            ['id' =>  3, 'name' => 'Low Oil Level',               'name_ar' => 'انخفاض مستوى الزيت',            'category' => 'engine',        'icon' => 'bi bi-droplet-fill'],
            ['id' =>  4, 'name' => 'Engine Knocking Sound',       'name_ar' => 'صوت طرق في المحرك',             'category' => 'engine',        'icon' => 'bi bi-volume-up'],
            ['id' =>  5, 'name' => 'Rough Idle / Vibration',      'name_ar' => 'اهتزاز عند الوقوف',             'category' => 'engine',        'icon' => 'bi bi-activity'],
            ['id' =>  6, 'name' => 'Check Engine Light',          'name_ar' => 'ضوء فحص المحرك',                'category' => 'engine',        'icon' => 'bi bi-lightbulb'],
            ['id' =>  7, 'name' => 'Engine Wont Start',           'name_ar' => 'المحرك لا يعمل',                'category' => 'engine',        'icon' => 'bi bi-power'],
            ['id' =>  8, 'name' => 'Loss of Power',               'name_ar' => 'فقدان القوة',                   'category' => 'engine',        'icon' => 'bi bi-speedometer'],
            ['id' =>  9, 'name' => 'Engine Stalling',             'name_ar' => 'توقف المحرك فجأة',              'category' => 'engine',        'icon' => 'bi bi-stop-circle'],
            // نظام التبريد
            ['id' => 10, 'name' => 'Low Coolant Level',           'name_ar' => 'انخفاض مستوى سائل التبريد',     'category' => 'cooling',       'icon' => 'bi bi-droplet-half'],
            ['id' => 11, 'name' => 'Coolant Leak',                'name_ar' => 'تسرب سائل التبريد',             'category' => 'cooling',       'icon' => 'bi bi-droplet'],
            ['id' => 12, 'name' => 'Radiator Fan Not Working',    'name_ar' => 'مروحة الرديتير لا تعمل',        'category' => 'cooling',       'icon' => 'bi bi-fan'],
            // العادم والدخان
            ['id' => 13, 'name' => 'White Smoke from Exhaust',    'name_ar' => 'دخان أبيض من العادم',           'category' => 'exhaust',       'icon' => 'bi bi-cloud'],
            ['id' => 14, 'name' => 'Black Smoke from Exhaust',    'name_ar' => 'دخان أسود من العادم',           'category' => 'exhaust',       'icon' => 'bi bi-cloud-fill'],
            ['id' => 15, 'name' => 'Blue Smoke from Exhaust',     'name_ar' => 'دخان أزرق من العادم',           'category' => 'exhaust',       'icon' => 'bi bi-cloud-haze'],
            // الكهرباء
            ['id' => 16, 'name' => 'Battery Warning Light',       'name_ar' => 'ضوء تحذير البطارية',            'category' => 'electrical',    'icon' => 'bi bi-battery-half'],
            ['id' => 17, 'name' => 'Weak Battery',                'name_ar' => 'ضعف البطارية',                  'category' => 'electrical',    'icon' => 'bi bi-battery'],
            ['id' => 18, 'name' => 'Clicking Sound on Start',     'name_ar' => 'صوت طقطقة عند التشغيل',        'category' => 'electrical',    'icon' => 'bi bi-volume-down'],
            ['id' => 19, 'name' => 'Alternator Warning Light',    'name_ar' => 'ضوء الدينامو مضاء',             'category' => 'electrical',    'icon' => 'bi bi-lightning'],
            ['id' => 20, 'name' => 'Dim Headlights',              'name_ar' => 'ضعف إضاءة المصابيح',            'category' => 'electrical',    'icon' => 'bi bi-lightbulb-off'],
            // الفرامل
            ['id' => 21, 'name' => 'Brake Warning Light',         'name_ar' => 'ضوء تحذير الفرامل',             'category' => 'brakes',        'icon' => 'bi bi-octagon'],
            ['id' => 22, 'name' => 'Squealing Brakes',            'name_ar' => 'صرير عند الكبح',                'category' => 'brakes',        'icon' => 'bi bi-volume-mute'],
            ['id' => 23, 'name' => 'Spongy Brake Pedal',          'name_ar' => 'دواسة الفرامل طرية',            'category' => 'brakes',        'icon' => 'bi bi-arrow-down-square'],
            ['id' => 24, 'name' => 'Vehicle Pulls on Braking',    'name_ar' => 'السيارة تنحرف عند الكبح',       'category' => 'brakes',        'icon' => 'bi bi-arrow-left-right'],
            ['id' => 25, 'name' => 'Brake Fluid Leak',            'name_ar' => 'تسرب سائل الفرامل',             'category' => 'brakes',        'icon' => 'bi bi-droplet-fill'],
            // ناقل الحركة
            ['id' => 26, 'name' => 'Delayed Gear Shift',          'name_ar' => 'تأخر في تغيير السرعات',         'category' => 'transmission',  'icon' => 'bi bi-layers'],
            ['id' => 27, 'name' => 'Slipping Gears',              'name_ar' => 'انزلاق السرعات',                'category' => 'transmission',  'icon' => 'bi bi-arrow-down-up'],
            ['id' => 28, 'name' => 'Transmission Fluid Leak',     'name_ar' => 'تسرب زيت الفيتيس',             'category' => 'transmission',  'icon' => 'bi bi-moisture'],
            ['id' => 29, 'name' => 'Burning Smell',               'name_ar' => 'رائحة احتراق',                  'category' => 'general',       'icon' => 'bi bi-fire'],
            // الوقود
            ['id' => 30, 'name' => 'Poor Fuel Economy',           'name_ar' => 'زيادة استهلاك الوقود',          'category' => 'fuel',          'icon' => 'bi bi-fuel-pump'],
            ['id' => 31, 'name' => 'Fuel Smell Inside Car',       'name_ar' => 'رائحة بنزين داخل السيارة',     'category' => 'fuel',          'icon' => 'bi bi-droplet-half'],
            // التعليق والتوجيه
            ['id' => 32, 'name' => 'Vibration at High Speed',     'name_ar' => 'اهتزاز بالسرعة العالية',        'category' => 'suspension',    'icon' => 'bi bi-stars'],
            ['id' => 33, 'name' => 'Hard Steering',               'name_ar' => 'ثقل في عجلة القيادة',           'category' => 'suspension',    'icon' => 'bi bi-circle'],
            ['id' => 34, 'name' => 'Pulling to One Side',         'name_ar' => 'السيارة تنجرف لجانب',           'category' => 'suspension',    'icon' => 'bi bi-arrow-right'],
            // التكييف
            ['id' => 35, 'name' => 'AC Not Cooling',              'name_ar' => 'التكييف لا يبرد',               'category' => 'ac',            'icon' => 'bi bi-snow'],
        ];

        foreach ($symptomsData as $s) {
            Symptom::create(array_merge($s, ['is_active' => true]));
        }
        $this->command->info('✅ تم إضافة ' . count($symptomsData) . ' عرض');

        // ══════════════════════════════════════════════════════════════
        // 2. الأعطال — 15 عطل شائع
        // ══════════════════════════════════════════════════════════════
        $faultsData = [
            [
                'id' => 1,
                'name' => 'Thermostat Failure',
                'name_ar' => 'عطل الثرموستات',
                'category' => 'cooling', 'severity' => 'high',
                'description_ar' => 'الثرموستات يتحكم في درجة حرارة المحرك. عطله يؤدي لارتفاع حاد في الحرارة وقد يتلف المحرك.',
                'repair_steps_ar' => json_encode([
                    'أوقف السيارة فوراً وانتظر حتى يبرد المحرك (30 دقيقة على الأقل)',
                    'افحص مستوى سائل التبريد في خزان التمدد',
                    'تحقق من عمل الثرموستات: ضعه في ماء ساخن — يجب أن يفتح عند 88-92 درجة',
                    'استبدل الثرموستات إذا لم يفتح بشكل صحيح',
                    'أعد ملء سائل التبريد بالنوع المناسب لسيارتك',
                    'شغّل المحرك وراقب عداد الحرارة لمدة 10 دقائق',
                ]),
                'avg_repair_cost_min' => 50, 'avg_repair_cost_max' => 200,
            ],
            [
                'id' => 2,
                'name' => 'Head Gasket Failure',
                'name_ar' => 'فشل جوان رأس المحرك',
                'category' => 'engine', 'severity' => 'critical',
                'description_ar' => 'من أخطر الأعطال — يؤدي لاختلاط ماء التبريد بالزيت مما يسبب تدمير المحرك كاملاً.',
                'repair_steps_ar' => json_encode([
                    'أوقف السيارة فوراً وأطفئ المحرك — لا تكمل القيادة أبداً',
                    'لا تفتح غطاء الرديتير والمحرك ساخن (خطر الحرق)',
                    'اتصل بخدمة السحب — لا تقود السيارة',
                    'في الورشة: سيتم فحص ضغط الاسطوانات وفحص عينة الزيت',
                    'الإصلاح: فك رأس المحرك كاملاً واستبدال الجوان وتسوية السطح',
                ]),
                'avg_repair_cost_min' => 800, 'avg_repair_cost_max' => 3000,
            ],
            [
                'id' => 3,
                'name' => 'Oil Pump Failure',
                'name_ar' => 'عطل مضخة الزيت',
                'category' => 'engine', 'severity' => 'critical',
                'description_ar' => 'مضخة الزيت تضخ الزيت لجميع أجزاء المحرك. عطلها يسبب جفاف المحرك وتلفه الكامل.',
                'repair_steps_ar' => json_encode([
                    'أوقف المحرك فوراً عند رؤية ضوء تحذير الزيت',
                    'افحص مستوى الزيت بمقياس الديب ستيك',
                    'أضف زيتاً إذا كان منخفضاً وشغّل المحرك لثوانٍ',
                    'إذا بقي الضوء مضاءً — لا تشغّل المحرك واسحب للورشة',
                    'الإصلاح: استبدال مضخة الزيت وتغيير الزيت والفلتر',
                ]),
                'avg_repair_cost_min' => 300, 'avg_repair_cost_max' => 900,
            ],
            [
                'id' => 4,
                'name' => 'Battery Failure',
                'name_ar' => 'عطل البطارية',
                'category' => 'electrical', 'severity' => 'medium',
                'description_ar' => 'البطارية الضعيفة أو الميتة من أكثر الأعطال شيوعاً، تمنع تشغيل السيارة.',
                'repair_steps_ar' => json_encode([
                    'افحص فولتية البطارية بمولتيميتر (يجب 12.4-12.7V في السكون)',
                    'افحص ترابس البطارية — تأكد من نظافتها وإحكام ربطها',
                    'جرّب تشغيل السيارة بكابلات مساعدة من سيارة أخرى',
                    'إذا بدأت — اشحن البطارية لساعة على الأقل',
                    'إذا لم تتحسن — استبدل البطارية (عمرها الافتراضي 3-5 سنوات)',
                    'افحص الدينامو للتأكد من أنه يشحن البطارية بشكل صحيح',
                ]),
                'avg_repair_cost_min' => 80, 'avg_repair_cost_max' => 300,
            ],
            [
                'id' => 5,
                'name' => 'Alternator Failure',
                'name_ar' => 'عطل الدينامو (المولّد)',
                'category' => 'electrical', 'severity' => 'high',
                'description_ar' => 'الدينامو يشحن البطارية أثناء السير. عطله يؤدي لانقطاع الكهرباء تدريجياً.',
                'repair_steps_ar' => json_encode([
                    'افحص جهد الشحن: يجب 13.8-14.5V عند دوران المحرك',
                    'افحص سير الدينامو للتأكد من عدم انقطاعه أو انزلاقه',
                    'افحص الفرش الكربونية (Brushes) إذا كان الدينامو قديماً',
                    'استبدل الدينامو في ورشة كهرباء سيارات متخصصة',
                ]),
                'avg_repair_cost_min' => 200, 'avg_repair_cost_max' => 700,
            ],
            [
                'id' => 6,
                'name' => 'Spark Plug Failure',
                'name_ar' => 'عطل شمعات (بواجي) الإشعال',
                'category' => 'engine', 'severity' => 'medium',
                'description_ar' => 'الشمعات التالفة تسبب اهتزازاً في المحرك وزيادة استهلاك الوقود وانبعاثات عالية.',
                'repair_steps_ar' => json_encode([
                    'افحص لون الشمعة: رمادي فاتح = صحيح، أسود = حرق زائد للوقود، أبيض = احتراق عالٍ',
                    'افحص الفجوة بمفتاح الفجوة (يجب 0.8-1.2mm حسب نوع السيارة)',
                    'استبدل الشمعات كل 30,000-100,000 كم حسب نوعها',
                    'استبدل أسلاك الإشعال أيضاً إذا كانت قديمة',
                    'بعد التركيب: شغّل المحرك وتأكد من اختفاء الاهتزاز',
                ]),
                'avg_repair_cost_min' => 40, 'avg_repair_cost_max' => 200,
            ],
            [
                'id' => 7,
                'name' => 'Fuel Pump Failure',
                'name_ar' => 'عطل مضخة الوقود',
                'category' => 'fuel', 'severity' => 'high',
                'description_ar' => 'مضخة الوقود ترسل الوقود للمحرك. عطلها يمنع المحرك من العمل أو يجعله يتوقف فجأة.',
                'repair_steps_ar' => json_encode([
                    'افحص ضغط الوقود بمقياس الضغط (يجب 3-4 bar للبنزين)',
                    'استمع: عند تشغيل مفتاح الكونتاكت يجب سماع طنين خفيف من خزان البنزين',
                    'افحص فيوز مضخة الوقود في صندوق الفيوزات',
                    'افحص ريلاي مضخة الوقود',
                    'استبدل المضخة إذا لم تعمل (تكون داخل خزان البنزين عادةً)',
                ]),
                'avg_repair_cost_min' => 150, 'avg_repair_cost_max' => 600,
            ],
            [
                'id' => 8,
                'name' => 'Brake Pad Wear',
                'name_ar' => 'تآكل بطانة (تيل) الفرامل',
                'category' => 'brakes', 'severity' => 'high',
                'description_ar' => 'تآكل البطانة يقلل كفاءة التوقف ويشكّل خطراً مباشراً على السلامة.',
                'repair_steps_ar' => json_encode([
                    'افحص سماكة البطانة: إذا أقل من 3mm يجب الاستبدال الفوري',
                    'افحص سطح القرص (Disc) للتأكد من عدم وجود خدوش عميقة أو تشققات',
                    'استبدل البطانة على المحور كاملاً (يسار ويمين معاً) لضمان التوازن',
                    'إذا كان القرص متآكلاً — استبدله مع البطانة',
                    'افحص سائل الفرامل واملأ الخزان إذا لزم',
                    'اختبر الفرامل على سرعة 20 كم/ساعة قبل القيادة الطبيعية',
                ]),
                'avg_repair_cost_min' => 100, 'avg_repair_cost_max' => 400,
            ],
            [
                'id' => 9,
                'name' => 'Brake Fluid Leak',
                'name_ar' => 'تسرب سائل الفرامل',
                'category' => 'brakes', 'severity' => 'critical',
                'description_ar' => 'تسرب سائل الفرامل خطر جداً — يؤدي لفشل كامل في الفرامل أثناء القيادة.',
                'repair_steps_ar' => json_encode([
                    'أوقف السيارة فوراً إذا لاحظت دواسة فرامل طرية جداً أو تذهب للقاع',
                    'لا تقود السيارة — ادفعها أو اسحبها',
                    'ابحث عن مصدر التسرب: أسطوانة رئيسية، أسطوانات العجلات، خراطيم الفرامل',
                    'أصلح التسرب ثم أعد ملء السائل وافصل (Bleed) الهواء من الجهاز',
                ]),
                'avg_repair_cost_min' => 100, 'avg_repair_cost_max' => 500,
            ],
            [
                'id' => 10,
                'name' => 'Transmission Fluid Low',
                'name_ar' => 'نقص زيت ناقل الحركة (الفيتيس)',
                'category' => 'transmission', 'severity' => 'medium',
                'description_ar' => 'زيت الفيتيس يشحّت ناقل الحركة. نقصه يسبب تأخراً في تغيير السرعات وتلف الفيتيس.',
                'repair_steps_ar' => json_encode([
                    'افحص مستوى الزيت بمقياس الديب ستيك (مع دوران المحرك ودرجة حرارة عادية)',
                    'لاحظ لون الزيت: أحمر شفاف = جيد، بني داكن = يحتاج تغيير، وردي رغوي = مشكلة',
                    'ابحث عن تسرب تحت السيارة',
                    'أضف الزيت المناسب (ATF للأوتوماتيك، زيت فيتيس للعادي)',
                    'إذا كان الزيت داكناً — غيّره كاملاً مع الفلتر',
                ]),
                'avg_repair_cost_min' => 60, 'avg_repair_cost_max' => 250,
            ],
            [
                'id' => 11,
                'name' => 'Radiator Blockage',
                'name_ar' => 'انسداد الرديتير',
                'category' => 'cooling', 'severity' => 'high',
                'description_ar' => 'الرديتير المسدود لا يبرد سائل التبريد بكفاءة مما يرفع درجة حرارة المحرك.',
                'repair_steps_ar' => json_encode([
                    'دع المحرك يبرد تماماً ثم افحص الرديتير من الخارج',
                    'نظّف الرديتير بالهواء المضغوط أو الماء من الخلف للأمام',
                    'افحص سائل التبريد — إذا كان بُنياً أو متسخاً قم بغسيل الجهاز (Flush)',
                    'إذا كانت الأنابيب مسدودة داخلياً — استبدل الرديتير',
                ]),
                'avg_repair_cost_min' => 80, 'avg_repair_cost_max' => 400,
            ],
            [
                'id' => 12,
                'name' => 'Water Pump Failure',
                'name_ar' => 'عطل مضخة الماء',
                'category' => 'cooling', 'severity' => 'high',
                'description_ar' => 'مضخة الماء تضخ سائل التبريد. عطلها يوقف دوران السائل ويرفع الحرارة بسرعة.',
                'repair_steps_ar' => json_encode([
                    'افحص ما إذا كان سائل التبريد يدور (ضع يدك قرب خرطوم العودة بعد الإحماء)',
                    'استمع لصوت الحشرجة أو الصرير من منطقة المضخة',
                    'افحص وجود تسرب من محور المضخة',
                    'استبدل المضخة مع سير التوقيت إذا كانت مرتبطة به',
                ]),
                'avg_repair_cost_min' => 200, 'avg_repair_cost_max' => 600,
            ],
            [
                'id' => 13,
                'name' => 'Air Filter Clogged',
                'name_ar' => 'انسداد فلتر الهواء',
                'category' => 'engine', 'severity' => 'low',
                'description_ar' => 'فلتر الهواء المسدود يقلل كمية الهواء للمحرك مما يزيد استهلاك الوقود ويقلل الأداء.',
                'repair_steps_ar' => json_encode([
                    'افحص فلتر الهواء بصرياً — إذا كان أسوداً تماماً استبدله',
                    'نظّف الفلتر بالهواء المضغوط إذا كان متسخاً جزئياً فقط',
                    'استبدل الفلتر كل 15,000-30,000 كم أو سنة واحدة',
                    'الاستبدال سهل ورخيص جداً ويحسّن الأداء بشكل ملحوظ',
                ]),
                'avg_repair_cost_min' => 15, 'avg_repair_cost_max' => 60,
            ],
            [
                'id' => 14,
                'name' => 'Power Steering Failure',
                'name_ar' => 'عطل نظام التوجيه المعزّز',
                'category' => 'suspension', 'severity' => 'medium',
                'description_ar' => 'عطل التوجيه المعزّز يجعل الدوران ثقيلاً جداً خاصةً عند السرعات المنخفضة.',
                'repair_steps_ar' => json_encode([
                    'افحص مستوى زيت التوجيه في الخزان (للأنظمة الهيدروليكية)',
                    'افحص سير مضخة التوجيه للتأكد من عدم انقطاعه',
                    'ابحث عن تسرب في خراطيم التوجيه',
                    'للأنظمة الكهربائية (EPS): افحص الكود بجهاز OBD',
                ]),
                'avg_repair_cost_min' => 100, 'avg_repair_cost_max' => 800,
            ],
            [
                'id' => 15,
                'name' => 'AC Refrigerant Low',
                'name_ar' => 'نقص غاز التكييف',
                'category' => 'ac', 'severity' => 'low',
                'description_ar' => 'نقص غاز الفريون يجعل التكييف يعمل بدون تبريد فعّال.',
                'repair_steps_ar' => json_encode([
                    'شغّل التكييف على أقصى برودة وتحقق من الهواء الخارج',
                    'افحص ضغط الغاز بمانيفولد متخصص',
                    'ابحث عن تسرب في المجمّع أو الخراطيم',
                    'أعد شحن الغاز (R134a أو R1234yf حسب موديل السيارة)',
                    'إذا تكرر النقص — أصلح مكان التسرب أولاً',
                ]),
                'avg_repair_cost_min' => 50, 'avg_repair_cost_max' => 200,
            ],
        ];

        foreach ($faultsData as $f) {
            Fault::create(array_merge($f, ['is_active' => true]));
        }
        $this->command->info('✅ تم إضافة ' . count($faultsData) . ' عطل');

        // ══════════════════════════════════════════════════════════════
        // 3. القواعد — 55 قاعدة استدلال شاملة
        // ══════════════════════════════════════════════════════════════
        $rules = [

            // ────────────────────────────────────────────────
            // عطل 1: الثرموستات
            // ────────────────────────────────────────────────
            [
                'name' => 'حرارة + نقص سائل التبريد',
                'condition_symptom_ids' => [1, 10],   // ارتفاع حرارة + نقص سائل
                'fault_id' => 1, 'cf' => 0.85, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة + تسرب سائل التبريد',
                'condition_symptom_ids' => [1, 11],   // ارتفاع حرارة + تسرب
                'fault_id' => 1, 'cf' => 0.80, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة + مروحة لا تعمل',
                'condition_symptom_ids' => [1, 12],   // ارتفاع حرارة + مروحة
                'fault_id' => 1, 'cf' => 0.75, 'logic' => 'AND',
            ],
            [
                'name' => 'ارتفاع الحرارة وحده',
                'condition_symptom_ids' => [1],        // ارتفاع حرارة فقط
                'fault_id' => 1, 'cf' => 0.55, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة + نقص + تسرب (ثلاثي)',
                'condition_symptom_ids' => [1, 10, 11],
                'fault_id' => 1, 'cf' => 0.90, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 2: جوان رأس المحرك
            // ────────────────────────────────────────────────
            [
                'name' => 'دخان أبيض + حرارة + نقص سائل',
                'condition_symptom_ids' => [13, 1, 10],
                'fault_id' => 2, 'cf' => 0.95, 'logic' => 'AND',
            ],
            [
                'name' => 'دخان أبيض + حرارة',
                'condition_symptom_ids' => [13, 1],
                'fault_id' => 2, 'cf' => 0.82, 'logic' => 'AND',
            ],
            [
                'name' => 'دخان أبيض وحده',
                'condition_symptom_ids' => [13],
                'fault_id' => 2, 'cf' => 0.55, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة + دخان أبيض + زيت مستهلك',
                'condition_symptom_ids' => [13, 1, 3],
                'fault_id' => 2, 'cf' => 0.92, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 3: مضخة الزيت
            // ────────────────────────────────────────────────
            [
                'name' => 'ضوء ضغط الزيت + نقص الزيت',
                'condition_symptom_ids' => [2, 3],
                'fault_id' => 3, 'cf' => 0.90, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء ضغط الزيت + صوت طرق',
                'condition_symptom_ids' => [2, 4],
                'fault_id' => 3, 'cf' => 0.88, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء ضغط الزيت وحده',
                'condition_symptom_ids' => [2],
                'fault_id' => 3, 'cf' => 0.65, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء زيت + طرق + فقدان قوة',
                'condition_symptom_ids' => [2, 4, 8],
                'fault_id' => 3, 'cf' => 0.93, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 4: البطارية
            // ────────────────────────────────────────────────
            [
                'name' => 'لا يعمل + طقطقة + ضعف بطارية',
                'condition_symptom_ids' => [7, 18, 17],
                'fault_id' => 4, 'cf' => 0.95, 'logic' => 'AND',
            ],
            [
                'name' => 'لا يعمل + طقطقة',
                'condition_symptom_ids' => [7, 18],
                'fault_id' => 4, 'cf' => 0.88, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء البطارية + ضعف المصابيح',
                'condition_symptom_ids' => [16, 20],
                'fault_id' => 4, 'cf' => 0.80, 'logic' => 'AND',
            ],
            [
                'name' => 'ضعف بطارية + مصابيح ضعيفة',
                'condition_symptom_ids' => [17, 20],
                'fault_id' => 4, 'cf' => 0.78, 'logic' => 'AND',
            ],
            [
                'name' => 'لا يعمل + ضعف بطارية',
                'condition_symptom_ids' => [7, 17],
                'fault_id' => 4, 'cf' => 0.85, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء البطارية وحده',
                'condition_symptom_ids' => [16],
                'fault_id' => 4, 'cf' => 0.60, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 5: الدينامو
            // ────────────────────────────────────────────────
            [
                'name' => 'ضوء الدينامو + ضعف البطارية',
                'condition_symptom_ids' => [19, 17],
                'fault_id' => 5, 'cf' => 0.90, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء الدينامو + ضعف المصابيح',
                'condition_symptom_ids' => [19, 20],
                'fault_id' => 5, 'cf' => 0.85, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء الدينامو + ضوء البطارية',
                'condition_symptom_ids' => [19, 16],
                'fault_id' => 5, 'cf' => 0.88, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء الدينامو وحده',
                'condition_symptom_ids' => [19],
                'fault_id' => 5, 'cf' => 0.70, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء الدينامو + ضوء البطارية + مصابيح ضعيفة',
                'condition_symptom_ids' => [19, 16, 20],
                'fault_id' => 5, 'cf' => 0.93, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 6: الشمعات (البواجي)
            // ────────────────────────────────────────────────
            [
                'name' => 'اهتزاز + دخان أسود + زيادة استهلاك',
                'condition_symptom_ids' => [5, 14, 30],
                'fault_id' => 6, 'cf' => 0.90, 'logic' => 'AND',
            ],
            [
                'name' => 'اهتزاز + فقدان قوة',
                'condition_symptom_ids' => [5, 8],
                'fault_id' => 6, 'cf' => 0.75, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء فحص المحرك + اهتزاز',
                'condition_symptom_ids' => [6, 5],
                'fault_id' => 6, 'cf' => 0.80, 'logic' => 'AND',
            ],
            [
                'name' => 'اهتزاز + زيادة استهلاك',
                'condition_symptom_ids' => [5, 30],
                'fault_id' => 6, 'cf' => 0.72, 'logic' => 'AND',
            ],
            [
                'name' => 'دخان أسود + زيادة استهلاك',
                'condition_symptom_ids' => [14, 30],
                'fault_id' => 6, 'cf' => 0.70, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 7: مضخة الوقود
            // ────────────────────────────────────────────────
            [
                'name' => 'لا يعمل + رائحة بنزين',
                'condition_symptom_ids' => [7, 31],
                'fault_id' => 7, 'cf' => 0.80, 'logic' => 'AND',
            ],
            [
                'name' => 'توقف مفاجئ + فقدان قوة',
                'condition_symptom_ids' => [9, 8],
                'fault_id' => 7, 'cf' => 0.72, 'logic' => 'AND',
            ],
            [
                'name' => 'لا يعمل + ضوء فحص المحرك',
                'condition_symptom_ids' => [7, 6],
                'fault_id' => 7, 'cf' => 0.65, 'logic' => 'AND',
            ],
            [
                'name' => 'توقف فجأة + رائحة بنزين',
                'condition_symptom_ids' => [9, 31],
                'fault_id' => 7, 'cf' => 0.78, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 8: تآكل بطانة الفرامل
            // ────────────────────────────────────────────────
            [
                'name' => 'صرير فرامل + ضوء الفرامل',
                'condition_symptom_ids' => [22, 21],
                'fault_id' => 8, 'cf' => 0.92, 'logic' => 'AND',
            ],
            [
                'name' => 'صرير فرامل وحده',
                'condition_symptom_ids' => [22],
                'fault_id' => 8, 'cf' => 0.72, 'logic' => 'AND',
            ],
            [
                'name' => 'صرير + انحراف عند الكبح',
                'condition_symptom_ids' => [22, 24],
                'fault_id' => 8, 'cf' => 0.85, 'logic' => 'AND',
            ],
            [
                'name' => 'ضوء الفرامل + انحراف',
                'condition_symptom_ids' => [21, 24],
                'fault_id' => 8, 'cf' => 0.78, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 9: تسرب سائل الفرامل
            // ────────────────────────────────────────────────
            [
                'name' => 'فرامل طرية + تسرب سائل الفرامل',
                'condition_symptom_ids' => [23, 25],
                'fault_id' => 9, 'cf' => 0.95, 'logic' => 'AND',
            ],
            [
                'name' => 'فرامل طرية + ضوء الفرامل',
                'condition_symptom_ids' => [23, 21],
                'fault_id' => 9, 'cf' => 0.85, 'logic' => 'AND',
            ],
            [
                'name' => 'فرامل طرية وحده',
                'condition_symptom_ids' => [23],
                'fault_id' => 9, 'cf' => 0.70, 'logic' => 'AND',
            ],
            [
                'name' => 'تسرب سائل الفرامل وحده',
                'condition_symptom_ids' => [25],
                'fault_id' => 9, 'cf' => 0.75, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 10: نقص زيت الفيتيس
            // ────────────────────────────────────────────────
            [
                'name' => 'تأخر سرعات + انزلاق + تسرب زيت فيتيس',
                'condition_symptom_ids' => [26, 27, 28],
                'fault_id' => 10, 'cf' => 0.92, 'logic' => 'AND',
            ],
            [
                'name' => 'تأخر في السرعات + انزلاق',
                'condition_symptom_ids' => [26, 27],
                'fault_id' => 10, 'cf' => 0.80, 'logic' => 'AND',
            ],
            [
                'name' => 'تسرب زيت فيتيس + رائحة احتراق',
                'condition_symptom_ids' => [28, 29],
                'fault_id' => 10, 'cf' => 0.78, 'logic' => 'AND',
            ],
            [
                'name' => 'انزلاق السرعات وحده',
                'condition_symptom_ids' => [27],
                'fault_id' => 10, 'cf' => 0.62, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 11: انسداد الرديتير
            // ────────────────────────────────────────────────
            [
                'name' => 'حرارة + نقص سائل + بدون تسرب',
                'condition_symptom_ids' => [1, 10],
                'fault_id' => 11, 'cf' => 0.65, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة متكررة بعد إضافة سائل',
                'condition_symptom_ids' => [1, 6],
                'fault_id' => 11, 'cf' => 0.60, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 12: مضخة الماء
            // ────────────────────────────────────────────────
            [
                'name' => 'حرارة + تسرب من المضخة + صوت',
                'condition_symptom_ids' => [1, 11, 4],
                'fault_id' => 12, 'cf' => 0.88, 'logic' => 'AND',
            ],
            [
                'name' => 'حرارة + تسرب سائل التبريد',
                'condition_symptom_ids' => [1, 11],
                'fault_id' => 12, 'cf' => 0.72, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 13: فلتر الهواء
            // ────────────────────────────────────────────────
            [
                'name' => 'زيادة استهلاك + فقدان قوة',
                'condition_symptom_ids' => [30, 8],
                'fault_id' => 13, 'cf' => 0.70, 'logic' => 'AND',
            ],
            [
                'name' => 'دخان أسود + زيادة استهلاك + فقدان قوة',
                'condition_symptom_ids' => [14, 30, 8],
                'fault_id' => 13, 'cf' => 0.78, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 14: التوجيه المعزّز
            // ────────────────────────────────────────────────
            [
                'name' => 'ثقل العجلة + انجراف جانبي',
                'condition_symptom_ids' => [33, 34],
                'fault_id' => 14, 'cf' => 0.88, 'logic' => 'AND',
            ],
            [
                'name' => 'ثقل عجلة القيادة وحده',
                'condition_symptom_ids' => [33],
                'fault_id' => 14, 'cf' => 0.72, 'logic' => 'AND',
            ],
            [
                'name' => 'اهتزاز بالسرعة + انجراف',
                'condition_symptom_ids' => [32, 34],
                'fault_id' => 14, 'cf' => 0.70, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // عطل 15: غاز التكييف
            // ────────────────────────────────────────────────
            [
                'name' => 'التكييف لا يبرد وحده',
                'condition_symptom_ids' => [35],
                'fault_id' => 15, 'cf' => 0.80, 'logic' => 'AND',
            ],

            // ────────────────────────────────────────────────
            // قواعد OR — عرض واحد يكفي
            // ────────────────────────────────────────────────
            [
                'name' => 'OR: أي عرض تبريد → ثرموستات',
                'condition_symptom_ids' => [1, 10, 11, 12],
                'fault_id' => 1, 'cf' => 0.50, 'logic' => 'OR',
            ],
            [
                'name' => 'OR: أي عرض كهربائي → بطارية',
                'condition_symptom_ids' => [16, 17, 18, 20],
                'fault_id' => 4, 'cf' => 0.50, 'logic' => 'OR',
            ],
            [
                'name' => 'OR: أي عرض دخان → جوان',
                'condition_symptom_ids' => [13, 15],
                'fault_id' => 2, 'cf' => 0.45, 'logic' => 'OR',
            ],
        ];

        foreach ($rules as $r) {
            Rule::create([
                'name'                   => $r['name'],
                'condition_symptom_ids'  => $r['condition_symptom_ids'],
                'fault_id'               => $r['fault_id'],
                'cf'                     => $r['cf'],
                'logic'                  => $r['logic'],
                'is_active'              => true,
                'notes'                  => null,
            ]);
        }

        $this->command->info('✅ تم إضافة ' . count($rules) . ' قاعدة استدلال');

        // ══════════════════════════════════════════════════════════════
        // 4. ربط الأعراض بالأعطال (fault_symptom pivot)
        // ══════════════════════════════════════════════════════════════
        $pivotData = [
            // ثرموستات
            [1, 1, 0.90], [1, 10, 0.85], [1, 11, 0.80], [1, 12, 0.75],
            // جوان رأس المحرك
            [2, 1, 0.88], [2, 13, 0.95], [2, 10, 0.80], [2, 3, 0.70],
            // مضخة الزيت
            [3, 2, 0.92], [3, 3, 0.88], [3, 4, 0.85], [3, 8, 0.75],
            // بطارية
            [4, 7, 0.90], [4, 17, 0.88], [4, 18, 0.92], [4, 16, 0.85], [4, 20, 0.80],
            // دينامو
            [5, 19, 0.92], [5, 17, 0.80], [5, 20, 0.85], [5, 16, 0.78],
            // شمعات
            [6, 5, 0.85], [6, 14, 0.80], [6, 30, 0.75], [6, 8, 0.78], [6, 6, 0.70],
            // مضخة وقود
            [7, 7, 0.80], [7, 9, 0.82], [7, 31, 0.78], [7, 8, 0.72],
            // بطانة فرامل
            [8, 22, 0.92], [8, 21, 0.85], [8, 24, 0.80],
            // تسرب فرامل
            [9, 23, 0.90], [9, 25, 0.92], [9, 21, 0.80],
            // فيتيس
            [10, 26, 0.85], [10, 27, 0.88], [10, 28, 0.80], [10, 29, 0.72],
            // رديتير
            [11, 1, 0.70], [11, 10, 0.75], [11, 6, 0.60],
            // مضخة ماء
            [12, 1, 0.78], [12, 11, 0.80], [12, 4, 0.70],
            // فلتر هواء
            [13, 30, 0.72], [13, 8, 0.70], [13, 14, 0.68],
            // توجيه
            [14, 33, 0.88], [14, 34, 0.80], [14, 32, 0.70],
            // تكييف
            [15, 35, 0.90],
        ];

        foreach ($pivotData as [$faultId, $symptomId, $cf]) {
            DB::table('fault_symptom')->insertOrIgnore([
                'fault_id'   => $faultId,
                'symptom_id' => $symptomId,
                'cf'         => $cf,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ تم ربط الأعراض بالأعطال');

        // ══════════════════════════════════════════════════════════════
        // ملخص نهائي
        // ══════════════════════════════════════════════════════════════
        $this->command->newLine();
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  ✅ تم تشغيل الـ Seeder بنجاح!');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  📋 الأعراض  : ' . Symptom::count());
        $this->command->info('  ⚠️  الأعطال  : ' . Fault::count());
        $this->command->info('  📐 القواعد  : ' . Rule::count());
        $this->command->info('═══════════════════════════════════════');
        $this->command->newLine();
        $this->command->warn('  جرّب التشخيص الآن بهذه الأعراض:');
        $this->command->line('  • ارتفاع حرارة المحرك + نقص سائل التبريد');
        $this->command->line('  → يجب أن يظهر: عطل الثرموستات (85%)');
        $this->command->newLine();
    }
}