<?php

namespace App\Filament\Resources\RecommendationLogs\Pages;

use App\Filament\Resources\RecommendationLogs\RecommendationLogResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRecommendationLog extends ViewRecord
{
    protected static string $resource = RecommendationLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
