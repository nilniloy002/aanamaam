<?php

namespace App\Filament\Resources\Sites\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->live(onBlur: true),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('category')->options(['Research' => 'Research', 'Article' => 'Article', 'Guide' => 'Guide']),
                TextInput::make('external_url')->url(),
                Textarea::make('excerpt')->columnSpanFull(),
                RichEditor::make('body')->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList'])->columnSpanFull(),
                Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->required()->default('draft'),
                DateTimePicker::make('published_at'),
                TextInput::make('seo_title'),
                Textarea::make('seo_description')->columnSpanFull(),
            ]);
    }
}
