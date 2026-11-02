<?php

namespace App\Filament\Resources\Members\Tables;

use App\Enums\MemberStatus;
use App\Filament\Forms\Bilingual;
use App\Models\Member;
use App\Models\MemberGroup;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->disk('public')->circular()->label(''),
                TextColumn::make('name')
                    ->searchable(query: Bilingual::search(['name']))
                    ->weight('medium')
                    ->description(fn (Member $record): ?string => $record->email),
                TextColumn::make('group.name')->label('Group')->placeholder('—'),
                TextColumn::make('status')->badge()->color(fn (MemberStatus $state): string => $state === MemberStatus::Current ? 'success' : 'gray'),
                TextColumn::make('user.name')->label('Login')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->filters([
                SelectFilter::make('status')->options(MemberStatus::class),
                SelectFilter::make('member_group_id')
                    ->label('Group')
                    ->options(fn () => MemberGroup::query()->orderBy('sort')->get()->pluck('name', 'id')),
            ])
            ->recordActions([
                Action::make('view')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Member $record): string => route('members.show', $record), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
