<?php

namespace App\Filament\Blocks;

use Filament\Forms\Components\Builder;

class PageBlocks
{
    /**
     * Every block available in the page builder, in the order the block picker lists them.
     *
     * @return list<class-string<PageBlock>>
     */
    public static function all(): array
    {
        return [
            HeroBlock::class,
            RichTextBlock::class,
            ImageTextBlock::class,
            ImageBlock::class,
            CardsBlock::class,
            CallToActionBlock::class,
            ContactBlock::class,
            ResearchAreasBlock::class,
            StatsBlock::class,
            MemberListBlock::class,
            MemberProfileBlock::class,
            ProjectListBlock::class,
            PublicationListBlock::class,
            NewsListBlock::class,
            AlbumGridBlock::class,
        ];
    }

    /**
     * @return class-string<PageBlock>|null
     */
    public static function find(string $name): ?string
    {
        foreach (self::all() as $block) {
            if ($block::name() === $name) {
                return $block;
            }
        }

        return null;
    }

    public static function builder(string $name = 'content'): Builder
    {
        return Builder::make($name)
            ->hiddenLabel()
            ->blocks(array_map(fn (string $block) => $block::make(), self::all()))
            ->blockPickerColumns(3)
            ->blockPickerWidth('3xl')
            ->collapsible()
            ->cloneable()
            ->addActionLabel('Add a section')
            ->columnSpanFull();
    }
}
