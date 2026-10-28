<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Enums\MemberStatus;
use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Models\MemberGroup;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make(self::profileComponents())->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Photo')->schema([
                        Fields::image('photo', 'members')->hiddenLabel()->imageAspectRatio('3:4')->imageEditorAspectRatioOptions(['3:4', '1:1']),
                    ]),
                    Section::make('Listing')->schema([
                        Select::make('status')->options(MemberStatus::class)->default(MemberStatus::Current->value)->required(),
                        Select::make('member_group_id')
                            ->label('Group')
                            ->options(fn () => MemberGroup::query()->orderBy('sort')->get()->pluck('name', 'id')),
                        TextInput::make('graduation_year')->numeric()->minValue(1990)->maxValue(2100),
                        Fields::visible(),
                        Fields::slug(),
                    ]),
                    Section::make('Login account')
                        ->description('Link an account so this person can edit their own profile.')
                        ->schema([
                            Select::make('user_id')
                                ->hiddenLabel()
                                ->options(fn () => User::query()->orderBy('name')->pluck('name', 'id'))
                                ->searchable()
                                ->unique(ignoreRecord: true),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }

    /**
     * The fields a member may edit about themselves; reused by the "My profile" page.
     *
     * @return array<Component>
     */
    public static function profileComponents(): array
    {
        return [
            Section::make('Profile')->schema([
                Bilingual::make('name', fn (string $name) => TextInput::make($name)->maxLength(120), required: true),
                Bilingual::make('position', fn (string $name) => TextInput::make($name), 'Title / position'),
                Bilingual::make('affiliation', fn (string $name) => Textarea::make($name)->rows(2), 'Affiliation'),
                Bilingual::make('interests', fn (string $name) => Textarea::make($name)->rows(2), 'Research interests'),
                Grid::make(2)->schema([
                    TextInput::make('email')
                        ->helperText('Separate several addresses with a comma.')
                        ->regex('/^\s*[^@\s,]+@[^@\s,]+\.[^@\s,]+(\s*,\s*[^@\s,]+@[^@\s,]+\.[^@\s,]+)*\s*$/'),
                    TextInput::make('phone')->tel(),
                ]),
            ]),
            Section::make('Profile sections')
                ->description('Education, experience, thesis, awards… add as many as you like and drag to reorder.')
                ->schema([
                    Repeater::make('sections')
                        ->hiddenLabel()
                        ->schema([
                            Bilingual::make('heading', fn (string $name) => TextInput::make($name), required: true),
                            Bilingual::make('body', fn (string $name) => Fields::richText($name), 'Content'),
                        ])
                        ->collapsible()
                        ->collapsed()
                        ->cloneable()
                        ->itemLabel(fn (array $state): ?string => localized($state['heading'] ?? null))
                        ->addActionLabel('Add section')
                        ->defaultItems(0),
                ]),
            Section::make('Links')
                ->schema([
                    Repeater::make('links')
                        ->hiddenLabel()
                        ->schema([
                            TextInput::make('label')->required()->placeholder('Google Scholar'),
                            TextInput::make('url')->url()->required(),
                        ])
                        ->columns(2)
                        ->addActionLabel('Add link')
                        ->defaultItems(0),
                ])
                ->collapsible(),
        ];
    }
}
