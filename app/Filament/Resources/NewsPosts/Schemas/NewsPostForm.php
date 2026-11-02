<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use App\Enums\NewsType;
use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make('Post')->schema([
                        Bilingual::make('title', fn (string $name) => TextInput::make($name)->maxLength(200), required: true),
                        Bilingual::make('excerpt', fn (string $name) => Textarea::make($name)->rows(2)->maxLength(400), 'Summary (shown in lists)'),
                        Bilingual::make('body', fn (string $name) => Fields::richText($name), 'Content'),
                    ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Publishing')->schema([
                        Select::make('type')->options(NewsType::class)->default(NewsType::News->value)->required(),
                        DateTimePicker::make('published_at')->label('Publish date')->default(now())->required(),
                        Toggle::make('is_published')->label('Published')->default(true),
                        Toggle::make('is_pinned')->label('Pin to the top'),
                        Fields::slug(),
                    ]),
                    Section::make('Cover image')->schema([
                        Fields::image('cover', 'news')->hiddenLabel(),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
