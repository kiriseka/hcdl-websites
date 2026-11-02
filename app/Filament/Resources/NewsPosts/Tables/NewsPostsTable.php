<?php

namespace App\Filament\Resources\NewsPosts\Tables;

use App\Enums\NewsType;
use App\Filament\Forms\Bilingual;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')->disk('public')->square()->label(''),
                TextColumn::make('title')
                    ->searchable(query: Bilingual::search(['title']))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('type')->badge(),
                TextColumn::make('published_at')->label('Published')->date()->sortable(),
                IconColumn::make('is_published')->label('Live')->boolean(),
                IconColumn::make('is_pinned')->label('Pinned')->boolean(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('type')->options(NewsType::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
