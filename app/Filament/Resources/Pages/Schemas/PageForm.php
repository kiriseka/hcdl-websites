<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Blocks\PageBlocks;
use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Models\Page;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page')
                    ->schema([
                        Bilingual::make('title', fn (string $name) => TextInput::make($name)->maxLength(160), required: true),
                        Fields::slug()
                            ->notIn(fn (?Page $record): array => $record?->isHome()
                                ? []
                                : [...config('admin.reserved_slugs'), config('admin.path')])
                            ->disabled(fn (?Page $record): bool => $record?->isHome() ?? false)
                            ->dehydrated(fn (?Page $record): bool => ! ($record?->isHome() ?? false))
                            ->helperText(fn (?Page $record): string => $record?->isHome()
                                ? 'This is the home page; it is always shown at the site root.'
                                : 'The page address, e.g. "about" for /about. Leave empty to generate it from the title.'),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->helperText('Unpublished pages are hidden from visitors and from the menu.')
                            ->default(true),
                    ])
                    ->columns(2),
                Section::make('Banner')
                    ->description('The title band at the top of the page.')
                    ->schema([
                        Toggle::make('show_banner')->label('Show banner')->default(true),
                        Bilingual::make('subtitle', fn (string $name) => Textarea::make($name)->rows(2)),
                        Fields::image('banner_image', 'pages')->label('Background image (optional)'),
                    ])
                    ->collapsible(),
                Section::make('Sections')
                    ->description('Build the page from sections. Drag to reorder, collapse to tidy up.')
                    ->schema([
                        PageBlocks::builder(),
                    ]),
                Section::make('Search engines')
                    ->schema([
                        Bilingual::make('meta_description', fn (string $name) => Textarea::make($name)->rows(2)->maxLength(300), 'Description shown in search results'),
                    ])
                    ->collapsed(),
            ])
            ->columns(1);
    }
}
