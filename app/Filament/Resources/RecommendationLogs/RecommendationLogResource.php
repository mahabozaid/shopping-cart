<?php

namespace App\Filament\Resources\RecommendationLogs;

use App\Filament\Resources\RecommendationLogs\Pages\CreateRecommendationLog;
use App\Filament\Resources\RecommendationLogs\Pages\EditRecommendationLog;
use App\Filament\Resources\RecommendationLogs\Pages\ListRecommendationLogs;
use App\Filament\Resources\RecommendationLogs\Pages\ViewRecommendationLog;
use App\Filament\Resources\RecommendationLogs\Schemas\RecommendationLogForm;
use App\Filament\Resources\RecommendationLogs\Schemas\RecommendationLogInfolist;
use App\Filament\Resources\RecommendationLogs\Tables\RecommendationLogsTable;
use Modules\Recommendation\Models\RecommendationLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RecommendationLogResource extends Resource
{
    protected static ?string $model = RecommendationLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return RecommendationLogForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RecommendationLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RecommendationLogsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRecommendationLogs::route('/'),
            'create' => CreateRecommendationLog::route('/create'),
            'view' => ViewRecommendationLog::route('/{record}'),
            'edit' => EditRecommendationLog::route('/{record}/edit'),
        ];
    }
}
