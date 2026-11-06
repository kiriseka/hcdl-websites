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
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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
                Textarea::make('title')->rows(2)->required(),
                Textarea::make('authors')
                    ->rows(2)
                    ->helperText('As printed in the paper, e.g. Song, Y., Bahn, S., & Yun, M. H.'),
                TextInput::make('venue')
                    ->label('Journal or proceedings')
                    ->maxLength(255),
                Grid::make(3)->schema([
                    TextInput::make('volume')->label('Volume (issue)')->placeholder('44(5)')->maxLength(50),
                    TextInput::make('pages')->label('Pages or article no.')->placeholder('671-684')->maxLength(50),
                    TextInput::make('location')
                        ->label('Place & dates')
                        ->helperText('For conference papers, e.g. Boston, U.S.A., 22-26 Oct. 2012.')
                        ->maxLength(255),
                ]),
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
                Section::make('Original citation')
                    ->description('The full reference imported from the old site. Only shown on the website when the title is empty.')
                    ->schema([
                        RichEditor::make('citation')
                            ->hiddenLabel()
                            ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'undo', 'redo']),
                    ])
                    ->collapsible()
                    ->collapsed(),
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
                TextColumn::make('title')
                    ->wrap()
                    ->placeholder('—')
                    ->description(fn (Publication $record): ?string => collect([$record->authors, $record->venue])->filter()->implode(' · ') ?: null)
                    ->searchable(['title', 'authors', 'venue', 'citation']),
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
