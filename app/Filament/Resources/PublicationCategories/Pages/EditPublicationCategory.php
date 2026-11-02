<?php

namespace App\Filament\Resources\PublicationCategories\Pages;

use App\Filament\Resources\PublicationCategories\PublicationCategoryResource;
use App\Models\PublicationCategory;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPublicationCategory extends EditRecord
{
    protected static string $resource = PublicationCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (PublicationCategory $record): bool => $record->publications()->exists())
                ->tooltip(fn (PublicationCategory $record): ?string => $record->publications()->exists() ? 'Move or delete its publications first' : null),
        ];
    }
}
