<?php

namespace Modules\Recommendation\Interfaces;

interface RecommendationAIProviderInterface
{
  /**
     * Generate an embedding vector for the given text.
     * 
     * @param string $text
     * @return array Vector array
     */
    public function getEmbedding(string $text): array;
}
