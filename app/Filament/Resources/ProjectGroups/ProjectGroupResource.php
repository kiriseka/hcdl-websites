<?php

namespace App\Filament\Resources\ProjectGroups;

use App\Filament\Forms\Bilingual;
use App\Filament\Resources\ProjectGroups\Pages\CreateProjectGroup;
use App\Filament\Resources\ProjectGroups\Pages\EditProjectGroup;
use App\Filament\Resources\ProjectGroups\Pages\ListProjectGroups;
use App\Models\ProjectGroup;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ProjectGroupResource extends Resource
{
    protected static ?string $model = ProjectGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?string $navigationLabel = 'Project periods';

    protected static ?string $modelLabel = 'project period';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Bilingual::make('title', fn (string $name) => Textarea::make($name)->rows(2), required: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->weight('medium')->wrap()->searchable(query: Bilingual::search(['title'])),
                TextColumn::make('projects_count')->counts('projects')->label('Projects'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (ProjectGroup $record): bool => $record->projects()->exists())
                    ->tooltip(fn (ProjectGroup $record): ?string => $record->projects()->exists() ? 'Move or delete its projects first' : null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectGroups::route('/'),
            'create' => CreateProjectGroup::route('/create'),
            'edit' => EditProjectGroup::route('/{record}/edit'),
        ];
    }
}
