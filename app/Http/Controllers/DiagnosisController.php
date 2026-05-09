<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use App\Models\DiagnosisLog;
use App\Services\InferenceEngine;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    public function __construct(private InferenceEngine $engine) {}

    /*
    |------------------------------------------------------------------
    | صفحة التشخيص الرئيسية — عامة بالكامل
    | لا تتطلب تسجيل دخول. يستخدمها الزوار والمسجلون والمديرون.
    |------------------------------------------------------------------
    */
    public function index()
    {
        $symptoms = Symptom::active()
                           ->orderBy('category')
                           ->orderBy('name_ar')
                           ->get()
                           ->groupBy('category');

        $categories = Symptom::CATEGORIES;

        return view('diagnosis.index', compact('symptoms', 'categories'));
    }

    /*
    |------------------------------------------------------------------
    | تنفيذ التشخيص — عام (POST)
    | يحفظ السجل سواء كان المستخدم مسجّلاً أم لا
    |------------------------------------------------------------------
    */
    public function diagnose(Request $request)
    {
        $request->validate([
            'symptom_ids'   => 'required|array|min:1',
            'symptom_ids.*' => 'integer|exists:symptoms,id',
        ]);

        $selectedIds = $request->input('symptom_ids');
        $results     = $this->engine->diagnose($selectedIds);

        // حفظ السجل (user_id = null للزوار)
        $log = DiagnosisLog::create([
            'user_id'              => auth()->id(),          // null إذا زائر
            'selected_symptom_ids' => $selectedIds,
            'result'               => $results,
            'top_fault_name'       => $results[0]['fault_name'] ?? null,
            'top_cf'               => $results[0]['cf'] ?? null,
            'session_id'           => session()->getId(),
            'ip_address'           => $request->ip(),
        ]);

        $selectedSymptoms = Symptom::whereIn('id', $selectedIds)->get();

        return view('diagnosis.result', compact('results', 'selectedSymptoms', 'log'));
    }

    /*
    |------------------------------------------------------------------
    | AJAX / API endpoint — يعيد JSON
    |------------------------------------------------------------------
    */
    public function diagnoseApi(Request $request)
    {
        $request->validate([
            'symptom_ids'   => 'required|array|min:1',
            'symptom_ids.*' => 'integer|exists:symptoms,id',
        ]);

        $results = $this->engine->diagnose($request->input('symptom_ids'));

        return response()->json([
            'success'       => true,
            'total_results' => count($results),
            'data'          => $results,
        ]);
    }

    /*
    |------------------------------------------------------------------
    | سجل التشخيصات الشخصي — يتطلب تسجيل دخول
    |------------------------------------------------------------------
    */
    public function history()
    {
        $logs = DiagnosisLog::where('user_id', auth()->id())
                            ->latest()
                            ->paginate(15);

        return view('diagnosis.history', compact('logs'));
    }
}