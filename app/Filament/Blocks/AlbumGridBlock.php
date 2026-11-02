<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Models\Album;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class AlbumGridBlock extends PageBlock
{
    public static function name(): string
    {
        return 'album_grid';
    }

    public static function label(): string
    {
        return 'Photo albums';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedPhoto;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            TextInput::make('limit')
                ->label('How many albums')
                ->helperText('0 shows every album, with pages.')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required(),
            TextInput::make('more_url')->label('"View all" link (optional)')->placeholder('/album'),
        ];
    }

    public static function viewData(array $data): array
    {
        $limit = (int) ($data['limit'] ?? 0);
        $query = Album::query()->published();

        return [
            'data' => $data,
            'albums' => $limit > 0 ? $query->limit($limit)->get() : $query->paginate(12, pageName: 'albums_page'),
        ];
    }
}
