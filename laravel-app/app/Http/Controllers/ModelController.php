<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\User;
use App\Services\MlService;
use Illuminate\Http\Request;

class ModelController extends Controller
{
    public function evaluation(MlService $mlService)
    {
        $evaluation = $mlService->getEvaluation();
        $modelInfo = $mlService->getModelInfo();

        return view('evaluation.index', compact('evaluation', 'modelInfo'));
    }

    public function manage(MlService $mlService)
    {
        $health = $mlService->health();
        $modelInfo = $mlService->getModelInfo();
        $thresholdSetting = SystemSetting::with('updater')->where('key', 'decision_threshold')->first();
        $threshold = (float) ($thresholdSetting->value ?? 0.5);
        $socUsers = User::select('id', 'name', 'email', 'role', 'created_at')->orderBy('id')->get();

        return view('models.index', compact('health', 'modelInfo', 'threshold', 'thresholdSetting', 'socUsers'));
    }

    public function updateThreshold(Request $request)
    {
        $request->validate([
            'threshold' => 'required|numeric|min:0.01|max:0.99',
        ]);

        SystemSetting::set('decision_threshold', $request->threshold, 'Threshold deteksi anomali/serangan');

        return back()->with('success', "Ambang batas berhasil diperbarui menjadi {$request->threshold} oleh {$request->user()->name}.");
    }
}

