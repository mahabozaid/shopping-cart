<?php

namespace App\Filament\Resources\RecommendationLogs\Pages;

use App\Filament\Resources\RecommendationLogs\RecommendationLogResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRecommendationLog extends EditRecord
{
    protected static string $resource = RecommendationLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
