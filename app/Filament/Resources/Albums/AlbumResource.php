<?php

namespace App\Filament\Resources\Albums;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\Albums\Pages\ListAlbums;
use App\Models\Album;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Photo albums';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Album')->schema([
                        Bilingual::make('title', fn (string $name) => TextInput::make($name)->maxLength(160), required: true),
                        Bilingual::make('description', fn (string $name) => Textarea::make($name)->rows(2)),
                    ]),
                    Section::make('Photos')
                        ->description('Drop many photos at once; drag to reorder.')
                        ->schema([
                            FileUpload::make('photos')
                                ->hiddenLabel()
                                ->image()
                                ->multiple()
                                ->reorderable()
                                ->appendFiles()
                                ->panelLayout('grid')
                                ->disk('public')
                                ->directory('albums')
                                ->visibility('public')
                                ->maxSize(12288)
                                ->maxFiles(200),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Details')->schema([
                        DatePicker::make('event_date')->label('Date'),
                        Toggle::make('is_published')->label('Published')->default(true),
                        Fields::slug(),
                    ]),
                    Section::make('Cover')
                        ->description('Optional; the first photo is used otherwise.')
                        ->schema([
                            Fields::image('cover', 'albums')->hiddenLabel(),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->state(fn (Album $record): ?string => $record->coverPath())
                    ->disk('public')
                    ->label(''),
                TextColumn::make('title')->weight('medium')->searchable(query: Bilingual::search(['title'])),
                TextColumn::make('event_date')->label('Date')->date()->sortable(),
                TextColumn::make('photos')
                    ->label('Photos')
                    ->state(fn (Album $record): int => count($record->photos ?? [])),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->defaultSort('event_date', 'desc')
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
            'index' => ListAlbums::route('/'),
            'create' => CreateAlbum::route('/create'),
            'edit' => EditAlbum::route('/{record}/edit'),
        ];
    }
}
