<?php

namespace App\Filament\Resources\PublicationCategories;

use App\Filament\Forms\Bilingual;
use App\Filament\Resources\PublicationCategories\Pages\CreatePublicationCategory;
use App\Filament\Resources\PublicationCategories\Pages\EditPublicationCategory;
use App\Filament\Resources\PublicationCategories\Pages\ListPublicationCategories;
use App\Models\PublicationCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PublicationCategoryResource extends Resource
{
    protected static ?string $model = PublicationCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?string $navigationLabel = 'Publication categories';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Bilingual::make('name', fn (string $name) => TextInput::make($name)->maxLength(120), required: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('medium')->searchable(query: Bilingual::search(['name'])),
                TextColumn::make('publications_count')->counts('publications')->label('Publications'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (PublicationCategory $record): bool => $record->publications()->exists())
                    ->tooltip(fn (PublicationCategory $record): ?string => $record->publications()->exists() ? 'Move or delete its publications first' : null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPublicationCategories::route('/'),
            'create' => CreatePublicationCategory::route('/create'),
            'edit' => EditPublicationCategory::route('/{record}/edit'),
        ];
    }
}
