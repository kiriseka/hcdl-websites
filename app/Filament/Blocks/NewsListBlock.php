<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Models\NewsPost;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class NewsListBlock extends PageBlock
{
    public static function name(): string
    {
        return 'news_list';
    }

    public static function label(): string
    {
        return 'News & notices';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedNewspaper;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            TextInput::make('limit')
                ->label('How many posts')
                ->helperText('0 shows every post, with pages.')
                ->numeric()
                ->minValue(0)
                ->default(3)
                ->required(),
            TextInput::make('more_url')->label('"View all" link (optional)')->placeholder('/news'),
        ];
    }

    public static function viewData(array $data): array
    {
        $limit = (int) ($data['limit'] ?? 3);
        $query = NewsPost::query()->live();

        return [
            'data' => $data,
            'posts' => $limit > 0 ? $query->limit($limit)->get() : $query->paginate(9, pageName: 'news_page'),
        ];
    }
}
