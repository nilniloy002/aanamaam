<?php

namespace App\Filament\Resources\ArtWorks;

use App\Filament\Resources\ArtWorks\Pages\CreateArtWork;
use App\Filament\Resources\ArtWorks\Pages\EditArtWork;
use App\Filament\Resources\ArtWorks\Pages\ListArtWorks;
use App\Filament\Resources\ArtWorks\Pages\ViewArtWork;
use App\Filament\Resources\ArtWorks\Schemas\ArtWorkForm;
use App\Filament\Resources\ArtWorks\Schemas\ArtWorkInfolist;
use App\Filament\Resources\ArtWorks\Tables\ArtWorksTable;
use App\Models\ArtWork;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArtWorkResource extends Resource
{
    protected static ?string $model = ArtWork::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ArtWorkForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ArtWorkInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArtWorksTable::configure($table);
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
            'index' => ListArtWorks::route('/'),
            'create' => CreateArtWork::route('/create'),
            'view' => ViewArtWork::route('/{record}'),
            'edit' => EditArtWork::route('/{record}/edit'),
        ];
    }
}
