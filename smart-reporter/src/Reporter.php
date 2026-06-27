<?php

namespace Fares\SmartReporter;

use Mpdf\Mpdf;
use Illuminate\Support\Collection;

class Reporter
{
    protected $data;
    protected $title = 'تقرير جديد';
    protected $columns = [];

    // دالة ستاتيك لتبسيط الاستدعاء (Method Chaining)
    public static function model($data)
    {
        $instance = new self();
        // تحويل البيانات لـ Collection لو كانت مصفوفة عادية
        $instance->data = $data instanceof Collection ? $data : collect($data);
        return $instance;
    }

    // تحديد عنوان التقرير
    public function title(string $title)
    {
        $this->title = $title;
        return $this;
    }

    // تحديد الأعمدة والعناوين المقابلة لها بالعربي
    public function columns(array $columns)
    {
        $this->columns = $columns;
        return $this;
    }

    // دالة توليد الـ PDF الاحترافية ودعم العربي 100%
    public function exportToPdf()
    {
        // 1. رندر الـ Blade view وحوله لـ HTML عادي
        $html = view('smart-reporter::report-template', [
            'data' => $this->data,
            'title' => $this->title,
            'columns' => $this->columns
        ])->render();

        // 2. إعداد مكتبة mPDF وتفعيل محرك الخطوط العربية تلقائياً
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'autoScriptToLang' => true, // سحر ربط الحروف العربية تلقائياً
            'autoLangToFont' => true,   // سحر اختيار الخط المناسب للعربي تلقائياً
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        // 3. إجبار المكتبة على القراءة من اليمين للشمال RTL
        $mpdf->SetDirectionality('rtl');

        // 4. كتابة الـ HTML داخل الـ PDF
        $mpdf->WriteHTML($html);

        // 5. تحميل الملف فوراً في المتصفح باسم التقرير
        return $mpdf->Output($this->title . '.pdf', 'D');
    }
}