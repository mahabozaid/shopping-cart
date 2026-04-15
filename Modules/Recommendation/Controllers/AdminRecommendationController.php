<?php

namespace Modules\Recommendation\Controllers;

use App\Http\Controllers\Controller;
use Modules\Recommendation\Models\RecommendationLog;

class AdminRecommendationController extends Controller
{
    public function index()
    {
        $logs = RecommendationLog::with('product')
            ->latest()
            ->paginate(10);

        // Get some stats
        $stats = [
            'total_requests' => RecommendationLog::count(),
            'semantic_search' => RecommendationLog::where('algorithm', 'semantic_search')->count(),
            'semantic_context' => RecommendationLog::where('algorithm', 'semantic_context')->count(),
        ];

        return view('recommendation::admin.index', compact('logs', 'stats'));
    }
}
