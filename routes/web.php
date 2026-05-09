<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SymptomController;
use App\Http\Controllers\Admin\FaultController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\Admin\LogController;

/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية العامة — لا تحتاج أي مصادقة
|--------------------------------------------------------------------------
*/
Route::get('/', [DiagnosisController::class, 'index'])->name('home'); // ← أضفنا ->name('home')

/*
|--------------------------------------------------------------------------
| مسارات التشخيص — عامة بالكامل (لا تحتاج تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::prefix('diagnosis')->name('diagnosis.')->group(function () {
    Route::get('/', [DiagnosisController::class, 'index'])->name('index');
    Route::post('/run', [DiagnosisController::class, 'diagnose'])->name('run');
    Route::post('/api', [DiagnosisController::class, 'diagnoseApi'])->name('api');
});

// السجل الشخصي يتطلب تسجيل دخول فقط
Route::get('/diagnosis/history', [DiagnosisController::class, 'history'])
    ->name('diagnosis.history')
    ->middleware('auth');





Route::middleware('auth')->group(function () {

    // ملف المستخدم الشخصي مع سجل التشخيصات
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])
        ->name('profile.show');

});



/*
|--------------------------------------------------------------------------
| مسارات المصادقة (Breeze / Jetstream)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| مسارات الإدارة — تتطلب: تسجيل دخول + صلاحية admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('symptoms', SymptomController::class);
        Route::resource('faults', FaultController::class);
        Route::resource('rules', RuleController::class);

        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    });