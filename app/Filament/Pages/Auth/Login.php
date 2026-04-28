<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Support\Enums\Alignment;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getHeading(): string | Htmlable
    {
        return 'Sign in to TestApp';
    }

    // public function getFormActionsAlignment(): string | Alignment
    // {
    //     return Alignment::Center;
    // }

    public function getMultiFactorChallengeFormActionsAlignment(): string | Alignment
    {
        return Alignment::Center;
    }
}