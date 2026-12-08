<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\PredictionLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $thresholdSetting = SystemSetting::with('updater')->where('key', 'decision_threshold')->first();
        $threshold = (float) ($thresholdSetting->value ?? 0.5);

        // Single query for prediction counts
        $predStats = PredictionLog::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN is_attack = 1 THEN 1 ELSE 0 END) as attacks,
            SUM(CASE WHEN is_attack = 0 THEN 1 ELSE 0 END) as normal
        ")->first();

        $totalAnalyzed = (int) ($predStats->total ?? 0);
        $totalAttacks = (int) ($predStats->attacks ?? 0);
        $totalNormal = (int) ($predStats->normal ?? 0);

        // Single query for severity distribution
        $severityCounts = Alert::selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        $severityDistribution = [
            'Critical' => (int) ($severityCounts['Critical'] ?? 0),
            'High' => (int) ($severityCounts['High'] ?? 0),
            'Medium' => (int) ($severityCounts['Medium'] ?? 0),
            'Low' => (int) ($severityCounts['Low'] ?? 0),
        ];

        // Single query for status distribution
        $statusCounts = Alert::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusDistribution = [
            'New' => (int) ($statusCounts['New'] ?? 0),
            'Investigating' => (int) ($statusCounts['Investigating'] ?? 0),
            'Resolved' => (int) ($statusCounts['Resolved'] ?? 0),
        ];

        $recentAlerts = Alert::with(['analyst', 'predictionLog.user'])->latest()->take(6)->get();

        return view('dashboard', compact(
            'threshold',
            'thresholdSetting',
            'totalAnalyzed',
            'totalAttacks',
            'totalNormal',
            'severityDistribution',
            'statusDistribution',
            'recentAlerts'
        ));
    }
}

