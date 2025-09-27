<?php
namespace App\Livewire\Filament\Breezy\Components;
use App\Enum\Image\AvatarEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

use Jeffgreco13\FilamentBreezy\Livewire\PersonalInfo;



class CustomPersonalInfo extends PersonalInfo

{
    protected function getProfileFormSchema(): array
    {
        return [
           TextInput::make('name')
                ->label('الاسم')
                ->required(),

           TextInput::make('email')
                ->label('البريد الإلكتروني')
                ->disabled(), // ← هذا يمنع التعديل





        ];
    }
}
