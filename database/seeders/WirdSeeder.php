<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WirdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wirds = [
            // ---------------- الفجر ----------------
            ['title' => 'الدعاء', 'period' => 'fajr'],
            ['title' => 'ترديد الأذان', 'period' => 'fajr'],
            ['title' => 'تكبيرة الإحرام', 'period' => 'fajr'],
            ['title' => 'حضور القلب', 'period' => 'fajr'],
            ['title' => 'أذكار الصلاة', 'period' => 'fajr'],
            ['title' => 'سنة الصلاة', 'period' => 'fajr'],
            ['title' => 'أذكار الصباح', 'period' => 'fajr'],
            ['title' => 'جلسة الضحى', 'period' => 'fajr'],
            ['title' => 'الاستغفار 1000', 'period' => 'fajr'],
            ['title' => 'قراءة القرآن (جزء)', 'period' => 'fajr'],
            ['title' => 'صلاة الضحى (4 ركعات)', 'period' => 'fajr'],

            // ---------------- الظهر ----------------
            ['title' => 'الدعاء', 'period' => 'dhuhr'],
            ['title' => 'ترديد الأذان', 'period' => 'dhuhr'],
            ['title' => 'تكبيرة الإحرام', 'period' => 'dhuhr'],
            ['title' => 'حضور القلب', 'period' => 'dhuhr'],
            ['title' => 'أذكار الصلاة', 'period' => 'dhuhr'],
            ['title' => 'سنة قبلية (4 ركعات)', 'period' => 'dhuhr'],
            ['title' => 'سنة بعدية (ركعتين)', 'period' => 'dhuhr'],
            ['title' => 'نفل مطلق (4 ركعات)', 'period' => 'dhuhr'],
            ['title' => 'قراءة القرآن (جزء)', 'period' => 'dhuhr'],
            ['title' => 'الصلاة على النبي 1000', 'period' => 'dhuhr'],

            // ---------------- العصر ----------------
            ['title' => 'الدعاء', 'period' => 'asr'],
            ['title' => 'ترديد الأذان', 'period' => 'asr'],
            ['title' => 'صلاة الجماعة', 'period' => 'asr'],
            ['title' => 'تكبيرة الإحرام', 'period' => 'asr'],
            ['title' => 'حضور القلب', 'period' => 'asr'],
            ['title' => 'أذكار الصلاة', 'period' => 'asr'],
            ['title' => 'الباقيات الصالحات 500', 'period' => 'asr'],
            ['title' => 'أذكار المساء', 'period' => 'asr'],
            ['title' => 'قراءة القرآن (جزء)', 'period' => 'asr'],

            // ---------------- المغرب ----------------
            ['title' => 'الدعاء', 'period' => 'maghrib'],
            ['title' => 'ترديد الأذان', 'period' => 'maghrib'],
            ['title' => 'تكبيرة الإحرام', 'period' => 'maghrib'],
            ['title' => 'حضور القلب', 'period' => 'maghrib'],
            ['title' => 'أذكار الصلاة', 'period' => 'maghrib'],
            ['title' => 'سنة الصلاة (ركعتين)', 'period' => 'maghrib'],
            ['title' => 'إحياء ما بين العشاءين (6 ركعات)', 'period' => 'maghrib'],
            ['title' => 'لا إله إلا الله 1000', 'period' => 'maghrib'],
            ['title' => 'قراءة القرآن (جزء)', 'period' => 'maghrib'],

            // ---------------- العشاء ----------------
            ['title' => 'الدعاء', 'period' => 'isha'],
            ['title' => 'ترديد الأذان', 'period' => 'isha'],
            ['title' => 'تكبيرة الإحرام', 'period' => 'isha'],
            ['title' => 'حضور القلب', 'period' => 'isha'],
            ['title' => 'أذكار الصلاة', 'period' => 'isha'],
            ['title' => 'سنة الصلاة (ركعتين)', 'period' => 'isha'],
            ['title' => 'الاستغفار 1000', 'period' => 'isha'],
            ['title' => 'قيام الليل / الوتر', 'period' => 'isha'],
            ['title' => 'قراءة القرآن (جزء)', 'period' => 'isha'],
            ['title' => 'التهجد (8 ركعات)', 'period' => 'isha'],

            // ---------------- الإيمان (أعمال عامة) ----------------
            ['title' => 'التوبة', 'period' => 'iman'],
            ['title' => 'التعبد باسم من أسماء الله الحسنى', 'period' => 'iman'],
            ['title' => 'تذكر الموت', 'period' => 'iman'],
            ['title' => 'محاسبة النفس', 'period' => 'iman'],
            ['title' => 'صلة الرحم', 'period' => 'iman'],
            ['title' => 'بر الوالدين', 'period' => 'iman'],
            ['title' => 'صدقة', 'period' => 'iman'],
        ];

        foreach ($wirds as $wird) {
            \App\Models\Wird::create($wird);
        }
    }

}
