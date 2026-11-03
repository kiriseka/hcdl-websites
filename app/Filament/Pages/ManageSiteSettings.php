<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use App\Models\SiteSetting;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    use HasPageShield;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?string $slug = 'site-settings';

    protected static ?int $navigationSort = 1;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->data ?? []);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lab identity')
                    ->schema([
                        TextInput::make('short_name')->label('Short name')->placeholder('HCDL')->maxLength(20),
                        Bilingual::make('lab_name', fn (string $name) => TextInput::make($name), 'Lab name', required: true),
                        Bilingual::make('tagline', fn (string $name) => Textarea::make($name)->rows(2), 'Tagline'),
                        Bilingual::make('university', fn (string $name) => TextInput::make($name), 'University'),
                        Bilingual::make('department', fn (string $name) => TextInput::make($name), 'Department'),
                        Grid::make(3)->schema([
                            Fields::image('logo', 'site')
                                ->label('Full logo (header)')
                                ->helperText('Shown at the top of every page, and when the site is shared without its own image.'),
                            Fields::image('logo_mark', 'site')
                                ->label('Small logo (fallback)')
                                ->helperText('Used in the header only when there is no full logo, and as the tab icon when there is none.'),
                            Fields::image('favicon', 'site')->label('Browser tab icon')->imageEditor(false),
                        ]),
                    ]),
                Section::make('Contact')
                    ->schema([
                        Bilingual::make('address', fn (string $name) => Textarea::make($name)->rows(2), 'Address'),
                        Grid::make(2)->schema([
                            TextInput::make('phone'),
                            TextInput::make('email')->email(),
                        ]),
                        TextInput::make('map_embed_url')
                            ->label('Map embed link')
                            ->url()
                            ->helperText('Google Maps → Share → Embed a map → copy only the link inside src="…".'),
                    ]),
                Section::make('Footer & links')
                    ->schema([
                        Bilingual::make('footer_note', fn (string $name) => Textarea::make($name)->rows(2), 'Footer note'),
                        Repeater::make('social_links')
                            ->label('Links shown in the footer')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('url')->url()->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Add link'),
                    ])
                    ->collapsible(),
                Section::make('Search engines & sharing')
                    ->schema([
                        Bilingual::make('seo_description', fn (string $name) => Textarea::make($name)->rows(2)->maxLength(300), 'Default description'),
                        Fields::image('share_image', 'site')->label('Image shown when the site is shared (1200×630)'),
                    ])
                    ->collapsed(),
            ])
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
                            Action::make('save')->label('Save settings')->submit('save'),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        SiteSetting::current()->update(['data' => $this->form->getState()]);

        Notification::make()->success()->title('Settings saved')->send();
    }
}
