<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use App\Models\ProjectGroup;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?string $navigationLabel = 'Research projects';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Select::make('project_group_id')
                        ->label('Period')
                        ->options(fn () => ProjectGroup::query()->orderBy('sort')->get()->pluck('title', 'id'))
                        ->required()
                        ->columnSpan(2),
                    TextInput::make('number')->numeric()->helperText('Optional list number.'),
                ]),
                Bilingual::make('title', fn (string $name) => Textarea::make($name)->rows(2), required: true),
                Bilingual::make('sponsor', fn (string $name) => TextInput::make($name), 'Sponsor / client'),
                Fields::image('logo', 'projects')
                    ->label('Sponsor logo (optional)')
                    ->helperText('Shown beside the project on the website. A transparent PNG works best.')
                    ->imageEditor(false),
                TextInput::make('period')->label('Years')->placeholder('2019-2023'),
                Bilingual::make('description', fn (string $name) => Textarea::make($name)
                    ->rows(4)
                    ->maxLength(1000)
                    ->helperText('Two or three sentences on what the lab did in this project. Shown under the title on the website.'), 'Brief explanation'),
                Fields::visible(),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')->disk('public')->label('')->toggleable(),
                TextColumn::make('number')->label('#')->placeholder('—'),
                TextColumn::make('title')
                    ->searchable(query: Bilingual::search(['title', 'sponsor']))
                    ->wrap()
                    ->description(fn (Project $record): ?string => collect([$record->sponsor, $record->period])->filter()->implode(' · ')),
                IconColumn::make('has_description')
                    ->label('Explained')
                    ->state(fn (Project $record): bool => filled($record->description))
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('group.title')->label('Period')->limit(40)->toggleable(),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->filters([
                SelectFilter::make('project_group_id')
                    ->label('Period')
                    ->options(fn () => ProjectGroup::query()->orderBy('sort')->get()->pluck('title', 'id')),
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

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
