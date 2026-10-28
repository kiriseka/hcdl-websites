<?php

namespace App\Filament\Resources\MenuItems\Schemas;

use App\Enums\MenuItemType;
use App\Filament\Forms\Bilingual;
use App\Models\Page;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::components());
    }

    /**
     * Shared with the dropdown-items relation manager.
     *
     * @return array<Component|Field>
     */
    public static function components(bool $allowGroup = true): array
    {
        return [
            Bilingual::make('label', fn (string $name) => TextInput::make($name)->maxLength(60), required: true),
            ToggleButtons::make('type')
                ->label('Links to')
                ->options(collect(MenuItemType::cases())
                    ->reject(fn (MenuItemType $type): bool => ! $allowGroup && $type === MenuItemType::Group)
                    ->mapWithKeys(fn (MenuItemType $type): array => [$type->value => $type->getLabel()]))
                ->default(MenuItemType::Page->value)
                ->inline()
                ->live()
                ->required()
                ->columnSpanFull(),
            Select::make('page_id')
                ->label('Page')
                ->options(fn () => Page::query()->orderBy('slug')->get()->pluck('title', 'id'))
                ->searchable()
                ->visible(fn (Get $get): bool => self::typeIs($get, MenuItemType::Page))
                ->required(fn (Get $get): bool => self::typeIs($get, MenuItemType::Page)),
            TextInput::make('url')
                ->label('URL')
                ->placeholder('/members/sangwoo-bahn or https://…')
                ->visible(fn (Get $get): bool => self::typeIs($get, MenuItemType::Url))
                ->required(fn (Get $get): bool => self::typeIs($get, MenuItemType::Url)),
            Toggle::make('open_in_new_tab')
                ->label('Open in a new tab')
                ->visible(fn (Get $get): bool => ! self::typeIs($get, MenuItemType::Group)),
            Toggle::make('is_visible')->label('Show in menu')->default(true),
        ];
    }

    private static function typeIs(Get $get, MenuItemType $type): bool
    {
        $value = $get('type');

        return ($value instanceof MenuItemType ? $value : MenuItemType::tryFrom((string) $value)) === $type;
    }
}
