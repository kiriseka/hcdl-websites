<?php

namespace App\Filament\Resources\MenuItems\Tables;

use App\Filament\Forms\Bilingual;
use App\Models\MenuItem;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('children'))
            ->columns(self::columns())
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    /**
     * @return array<Column>
     */
    public static function columns(): array
    {
        return [
            TextColumn::make('label')
                ->searchable(query: Bilingual::search(['label']))
                ->weight('medium')
                ->description(fn (MenuItem $record): ?string => $record->children_count
                    ? $record->children_count.' dropdown item(s)'
                    : null),
            TextColumn::make('type')->badge()->color('gray'),
            TextColumn::make('target')
                ->state(fn (MenuItem $record): ?string => $record->href())
                ->color('gray')
                ->placeholder('—'),
            ToggleColumn::make('is_visible')->label('Visible'),
        ];
    }
}
