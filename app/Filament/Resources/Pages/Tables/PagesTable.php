<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Filament\Forms\Bilingual;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(query: Bilingual::search(['title']))
                    ->weight('medium'),
                TextColumn::make('slug')
                    ->formatStateUsing(fn (Page $record): string => $record->isHome() ? '/' : '/'.$record->slug)
                    ->color('gray')
                    ->searchable(),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('updated_at')->label('Last edited')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->recordActions([
                Action::make('view')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Page $record): string => $record->url(), shouldOpenInNewTab: true)
                    ->visible(fn (Page $record): bool => $record->is_published),
                EditAction::make(),
            ]);
    }
}
