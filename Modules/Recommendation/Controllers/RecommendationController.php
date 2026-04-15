<?php

namespace Modules\Recommendation\Controllers;

use App\Http\Controllers\Controller;
use Modules\Recommendation\Services\RecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function __construct(
        private RecommendationService $recommendationService
    ) {
    }

    public function index(Request $request, ?int $productId = null): JsonResponse
    {
        $recommendations = $this->recommendationService->getRecommendations(
            $productId, 
            $request->input('q')
        );
        
        return response()->json($recommendations->values());
    }
}
