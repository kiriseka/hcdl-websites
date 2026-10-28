<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class Fields
{
    /**
     * An image upload stored on the public disk, with the built-in cropper.
     */
    public static function image(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->imageEditor()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->maxSize(8192);
    }

    /**
     * A rich text editor whose embedded images go to the public disk.
     */
    public static function richText(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('editor')
            ->fileAttachmentsVisibility('public');
    }

    /**
     * A URL slug; left empty, it is generated from the record's English (or Korean) title.
     */
    public static function slug(string $name = 'slug'): TextInput
    {
        return TextInput::make($name)
            ->label('URL slug')
            ->helperText('Lowercase letters, numbers and dashes. Leave empty to generate it from the title.')
            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
            ->maxLength(120)
            ->unique(ignoreRecord: true);
    }

    public static function visible(string $name = 'is_visible', string $label = 'Show on website'): Toggle
    {
        return Toggle::make($name)
            ->label($label)
            ->default(true);
    }
}
