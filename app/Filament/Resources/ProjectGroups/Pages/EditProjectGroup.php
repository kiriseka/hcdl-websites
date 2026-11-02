<?php

namespace App\Filament\Resources\ProjectGroups\Pages;

use App\Filament\Resources\ProjectGroups\ProjectGroupResource;
use App\Models\ProjectGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectGroup extends EditRecord
{
    protected static string $resource = ProjectGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (ProjectGroup $record): bool => $record->projects()->exists())
                ->tooltip(fn (ProjectGroup $record): ?string => $record->projects()->exists() ? 'Move or delete its projects first' : null),
        ];
    }
}
