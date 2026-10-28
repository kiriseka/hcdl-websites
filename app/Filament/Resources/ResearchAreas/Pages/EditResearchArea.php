<?php

namespace App\Filament\Resources\ResearchAreas\Pages;

use App\Filament\Resources\ResearchAreas\ResearchAreaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResearchArea extends EditRecord
{
    protected static string $resource = ResearchAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
