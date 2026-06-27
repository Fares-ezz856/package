<?php

namespace Fares\SmartReporter;

use Illuminate\Support\ServiceProvider;

class SmartReporterServiceProvider extends ServiceProvider
{
    public function register()
    {
        // تسجيل الكلاس الرئيسي في الـ Container لو احتاجناه
    }

    public function boot()
    {
        // تعريف لارفيل بمكان مجلد الـ Views الخاص بالحزمة
        $this->loadViewsFrom(__DIR__.'/Views', 'smart-reporter');
    }
}