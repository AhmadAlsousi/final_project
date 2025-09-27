<?php

namespace App\Filament\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;


class Login extends BaseLogin
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('phone')
                    ->rules(['required','exists:service_providers,phone'])
                    ->tel() // نوع الإدخال "هاتف"
                    ->placeholder('09XXXXXXXX')
                    ->prefixIcon('heroicon-o-phone') // أيقونة قبل الحقل

                    ->required()
                    ->autofocus()
                    ->columnSpanFull(),

        TextInput::make('password')

                    ->password()
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'phone' => $data['phone'],
            'password' => $data['password'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('admin.dashboard');
    }
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        if (!Auth::guard('serviceProvider')->attempt([
            'phone' => $data['phone'],
            'password' => $data['password'],
        ])) {
            $this->addError('data.password', '  Incorrect password ');
            return null; // ✅ هذا هو المطلوب عند الفشل
        }

        session()->regenerate();

        return app(LoginResponse::class); // ✅ هذا هو المطلوب عند النجاح
    }





    protected function hasTooManyLoginAttempts(): bool
    {
        return false;
    }

}
