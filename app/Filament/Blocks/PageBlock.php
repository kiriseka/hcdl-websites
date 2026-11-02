<?php

namespace App\Filament\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/**
 * A page-builder block: its admin form schema, plus the data its Blade view (resources/views/blocks) receives.
 */
abstract class PageBlock
{
    abstract public static function name(): string;

    abstract public static function label(): string;

    abstract public static function icon(): Heroicon;

    /**
     * @return array<Component|Field>
     */
    abstract public static function schema(): array;

    public static function make(): Block
    {
        return Block::make(static::name())
            ->label(function (?array $state): string {
                $heading = localized($state['heading'] ?? null);

                return filled($heading) ? static::label().': '.Str::limit($heading, 60) : static::label();
            })
            ->icon(static::icon())
            ->schema(static::schema());
    }

    public static function view(): string
    {
        return 'blocks.'.Str::kebab(Str::camel(static::name()));
    }

    /**
     * The variables handed to the block's view.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function viewData(array $data): array
    {
        return ['data' => $data];
    }
}
