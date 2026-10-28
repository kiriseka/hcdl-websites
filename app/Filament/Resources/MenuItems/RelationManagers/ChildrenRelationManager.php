<?php

namespace App\Filament\Resources\MenuItems\RelationManagers;

use App\Filament\Resources\MenuItems\Schemas\MenuItemForm;
use App\Filament\Resources\MenuItems\Tables\MenuItemsTable;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ChildrenRelationManager extends RelationManager
{
    protected static string $relationship = 'children';

    protected static ?string $title = 'Dropdown items';

    protected static ?string $modelLabel = 'dropdown item';

    public function form(Schema $schema): Schema
    {
        return $schema->components(MenuItemForm::components(allowGroup: false));
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns(MenuItemsTable::columns())
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
