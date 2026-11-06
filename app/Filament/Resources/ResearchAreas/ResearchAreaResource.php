<?php

namespace App\Filament\Resources\ResearchAreas;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Filament\Resources\ResearchAreas\Pages\CreateResearchArea;
use App\Filament\Resources\ResearchAreas\Pages\EditResearchArea;
use App\Filament\Resources\ResearchAreas\Pages\ListResearchAreas;
use App\Models\ResearchArea;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ResearchAreaResource extends Resource
{
    protected static ?string $model = ResearchArea::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLightBulb;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Bilingual::make('title', fn (string $name) => TextInput::make($name)->maxLength(120), required: true),
                Bilingual::make('description', fn (string $name) => Textarea::make($name)
                    ->rows(6)
                    ->helperText('Wrap words in ==double equals== to highlight them.')),
                Fields::image('image', 'research')->label('Illustration (optional)'),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public')->label(''),
                TextColumn::make('title')->weight('medium')->searchable(query: Bilingual::search(['title'])),
                TextColumn::make('description')->limit(90)->color('gray')->wrap(),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResearchAreas::route('/'),
            'create' => CreateResearchArea::route('/create'),
            'edit' => EditResearchArea::route('/{record}/edit'),
        ];
    }
}
