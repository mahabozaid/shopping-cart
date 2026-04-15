<?php

namespace App\Filament\Resources\RecommendationLogs\Pages;

use App\Filament\Resources\RecommendationLogs\RecommendationLogResource;
use Filament\Resources\Pages\ListRecords;

class ListRecommendationLogs extends ListRecords
{
    protected static string $resource = RecommendationLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action for logs
        ];
    }
}
