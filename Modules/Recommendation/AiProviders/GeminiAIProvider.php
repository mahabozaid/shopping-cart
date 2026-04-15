<?php

namespace Modules\Recommendation\AiProviders;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Recommendation\Interfaces\RecommendationAIProviderInterface;

class GeminiAIProvider implements RecommendationAIProviderInterface
{
    private string $apiKey;
    private string $baseUrl = "https://generativelanguage.googleapis.com/v1beta/models/";
    private string $embeddingModel = 'gemini-embedding-001';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
    }

    public function getEmbedding(string $text): array
    {
        if (!$this->apiKey || empty($text)) {
            return [];
        }

        $url = "{$this->baseUrl}{$this->embeddingModel}:embedContent?key={$this->apiKey}";

        try {
            $response = Http::post($url, [
                'content' => [
                    'parts' => [
                        ['text' => $text]
                    ]
                ]
            ]);

            if ($response->successful()) {
                return $response->json()['embedding']['values'] ?? [];
            } else {
                Log::error("Gemini embedding API error: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Gemini Embedding failed: " . $e->getMessage());
        }

        return [];
    }
}
