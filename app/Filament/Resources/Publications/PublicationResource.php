<?php

namespace App\Filament\Resources\Publications;

use App\Filament\Forms\Fields;
use App\Filament\Resources\Publications\Pages\CreatePublication;
use App\Filament\Resources\Publications\Pages\EditPublication;
use App\Filament\Resources\Publications\Pages\ListPublications;
use App\Models\Publication;
use App\Models\PublicationCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Select::make('publication_category_id')
                        ->label('Category')
                        ->options(fn () => PublicationCategory::query()->orderBy('sort')->get()->pluck('name', 'id'))
                        ->required()
                        ->columnSpan(2),
                    TextInput::make('year')->numeric()->minValue(1990)->maxValue(2100)->default(now()->year),
                ]),
                RichEditor::make('citation')
                    ->helperText('The full reference as it should appear, e.g. Authors (Year). Title. Journal, Volume(Issue), pages.')
                    ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'undo', 'redo'])
                    ->required(),
                Grid::make(2)->schema([
                    TextInput::make('link_url')->label('Link (DOI or publisher page)')->url(),
                    FileUpload::make('file')
                        ->label('PDF (optional)')
                        ->disk('public')
                        ->directory('publications')
                        ->visibility('public')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(20480),
                ]),
                Grid::make(2)->schema([
                    TextInput::make('sort')
                        ->label('Order within the year')
                        ->helperText('Lower numbers appear first among papers of the same year.')
                        ->numeric()
                        ->default(0),
                    Fields::visible(),
                ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->ordered())
            ->columns([
                TextColumn::make('year')->sortable(),
                TextColumn::make('citation')->html()->wrap()->searchable(),
                TextColumn::make('category.name')->label('Category')->toggleable(),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('publication_category_id')
                    ->label('Category')
                    ->options(fn () => PublicationCategory::query()->orderBy('sort')->get()->pluck('name', 'id')),
                SelectFilter::make('year')
                    ->options(fn () => Publication::query()->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year', 'year')),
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
            'index' => ListPublications::route('/'),
            'create' => CreatePublication::route('/create'),
            'edit' => EditPublication::route('/{record}/edit'),
        ];
    }
}
