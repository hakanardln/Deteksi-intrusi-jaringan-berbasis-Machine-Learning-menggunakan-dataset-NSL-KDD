<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MlService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('ML_SERVICE_URL', 'http://ml-service:5001'), '/');
    }

    public function health(): array
    {
        return Cache::remember('ml_service_health', 10, function () {
            try {
                $response = Http::timeout(2)->get("{$this->baseUrl}/health");
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                Log::warning("[MlService] Health check failed: " . $e->getMessage());
            }

            return [
                'status' => 'offline',
                'model_loaded' => false,
                'model_name' => 'N/A',
                'algorithm' => 'N/A',
                'n_features' => 0
            ];
        });
    }

    public function getModelInfo(): array
    {
        return Cache::remember('ml_service_model_info', 3600, function () {
            try {
                $response = Http::timeout(3)->get("{$this->baseUrl}/api/model-info");
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                Log::warning("[MlService] Failed to get model info: " . $e->getMessage());
            }

            return [];
        });
    }

    public function getEvaluation(): array
    {
        return Cache::remember('ml_service_evaluation', 3600, function () {
            try {
                $response = Http::timeout(3)->get("{$this->baseUrl}/api/evaluation");
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                Log::warning("[MlService] Failed to get evaluation: " . $e->getMessage());
            }

            return [];
        });
    }

    public function predict(array $features, float $threshold = 0.5): array
    {
        $response = Http::timeout(10)->post("{$this->baseUrl}/api/predict", [
            'features' => $features,
            'threshold' => $threshold,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \RuntimeException("ML Service Error: " . ($response->json('error') ?? $response->body()));
    }

    public function predictCsv($fileContent, string $fileName, float $threshold = 0.5): array
    {
        $response = Http::timeout(60)
            ->attach('file', $fileContent, $fileName)
            ->post("{$this->baseUrl}/api/predict-batch", [
                'threshold' => $threshold,
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \RuntimeException("ML Batch Service Error: " . ($response->json('error') ?? $response->body()));
    }
}

