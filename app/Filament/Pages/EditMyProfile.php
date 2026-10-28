<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Fields;
use App\Filament\Resources\Members\Schemas\MemberForm;
use App\Models\Member;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Lets any account linked to a member profile edit that profile, and nothing else.
 *
 * @property-read Schema $form
 */
class EditMyProfile extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $navigationLabel = 'My profile';

    protected static ?string $title = 'My profile';

    protected static ?string $slug = 'my-profile';

    protected static ?int $navigationSort = -1;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->member !== null;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->form->fill($this->member()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make(MemberForm::profileComponents())->columnSpan(['lg' => 2]),
                Section::make('Photo')
                    ->schema([
                        Fields::image('photo', 'members')->hiddenLabel()->imageAspectRatio('3:4')->imageEditorAspectRatioOptions(['3:4', '1:1']),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3])
            ->model($this->member())
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')->label('Save profile')->submit('save'),
                            Action::make('view')
                                ->label('View on website')
                                ->color('gray')
                                ->url(fn (): string => route('members.show', $this->member()), shouldOpenInNewTab: true),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $this->member()->update($this->form->getState());

        Notification::make()->success()->title('Profile saved')->send();
    }

    protected function member(): Member
    {
        return auth()->user()->member;
    }
}
