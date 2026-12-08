<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\PredictionLog;
use App\Models\SystemSetting;
use App\Services\MlService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        $threshold = (float) SystemSetting::get('decision_threshold', 0.5);
        $recentLogs = PredictionLog::latest()->take(10)->get();

        return view('predictions.index', compact('threshold', 'recentLogs'));
    }

    public function predict(Request $request, MlService $mlService)
    {
        $threshold = (float) SystemSetting::get('decision_threshold', 0.5);
        $features = $request->except(['_token', 'threshold']);

        try {
            $result = $mlService->predict($features, $threshold);

            // Log prediction under active authenticated user
            $log = PredictionLog::create([
                'user_id' => $request->user()->id,
                'prediction' => $result['prediction'],
                'is_attack' => $result['is_attack'],
                'attack_probability' => $result['attack_probability'],
                'normal_probability' => $result['normal_probability'],
                'threshold' => $result['threshold'],
                'category' => $result['category'],
                'specific_type' => $result['specific_type'],
                'severity' => $result['severity'],
                'raw_features' => $features,
            ]);

            // Create alert if attack detected (unassigned until investigated by an analyst)
            if ($result['is_attack']) {
                Alert::create([
                    'prediction_log_id' => $log->id,
                    'assigned_to' => null,
                    'alert_code' => 'ALT-' . date('Ymd-His') . '-' . rand(100, 999),
                    'protocol_type' => $features['protocol_type'] ?? 'N/A',
                    'service' => $features['service'] ?? 'N/A',
                    'flag' => $features['flag'] ?? 'N/A',
                    'src_bytes' => (float) ($features['src_bytes'] ?? 0),
                    'dst_bytes' => (float) ($features['dst_bytes'] ?? 0),
                    'count' => (float) ($features['count'] ?? 0),
                    'attack_prob' => $result['attack_probability'],
                    'category' => $result['category'],
                    'specific_type' => $result['specific_type'],
                    'severity' => $result['severity'],
                    'status' => 'New',
                    'analyst_notes' => "Terdeteksi otomatis via Analisis Model (Threshold: {$threshold})",
                    'top_factors' => $result['top_factors'] ?? [],
                    'raw_features' => $features,
                ]);
            }

            if ($request->wantsJson()) {
                return response()->json($result);
            }

            return back()->with('prediction_result', $result);
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function predictCsv(Request $request, MlService $mlService)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:20480',
        ]);

        $threshold = (float) SystemSetting::get('decision_threshold', 0.5);
        $file = $request->file('csv_file');

        try {
            $batchResult = $mlService->predictCsv(
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName(),
                $threshold
            );

            // Create dataset record under active user
            $dataset = \App\Models\Dataset::create([
                'name' => $file->getClientOriginalName(),
                'file_path' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'total_rows' => $batchResult['total'] ?? 0,
                'uploaded_by' => $request->user()->id,
                'status' => 'completed',
                'notes' => 'Diunggah via Batch CSV oleh ' . $request->user()->name,
            ]);

            // Save records to database
            foreach ($batchResult['results'] as $res) {
                if (isset($res['error'])) continue;

                $log = PredictionLog::create([
                    'user_id' => $request->user()->id,
                    'dataset_id' => $dataset->id,
                    'prediction' => $res['prediction'],
                    'is_attack' => $res['is_attack'],
                    'attack_probability' => $res['attack_probability'],
                    'normal_probability' => $res['normal_probability'],
                    'threshold' => $res['threshold'],
                    'category' => $res['category'],
                    'specific_type' => $res['specific_type'],
                    'severity' => $res['severity'],
                    'raw_features' => $res['features'] ?? [],
                ]);

                if ($res['is_attack']) {
                    Alert::create([
                        'prediction_log_id' => $log->id,
                        'assigned_to' => null,
                        'alert_code' => 'ALT-CSV-' . date('Ymd-His') . '-' . rand(1000, 9999),
                        'protocol_type' => $res['features']['protocol_type'] ?? 'N/A',
                        'service' => $res['features']['service'] ?? 'N/A',
                        'flag' => $res['features']['flag'] ?? 'N/A',
                        'src_bytes' => (float) ($res['features']['src_bytes'] ?? 0),
                        'dst_bytes' => (float) ($res['features']['dst_bytes'] ?? 0),
                        'count' => (float) ($res['features']['count'] ?? 0),
                        'attack_prob' => $res['attack_probability'],
                        'category' => $res['category'],
                        'specific_type' => $res['specific_type'],
                        'severity' => $res['severity'],
                        'status' => 'New',
                        'analyst_notes' => "Terdeteksi dari batch upload file: " . $file->getClientOriginalName(),
                        'top_factors' => $res['top_factors'] ?? [],
                        'raw_features' => $res['features'] ?? [],
                    ]);
                }
            }

            if ($request->wantsJson()) {
                return response()->json($batchResult);
            }

            return back()->with('batch_result', $batchResult);
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

