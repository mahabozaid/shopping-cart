<?php

namespace Modules\User\Services;

use Modules\User\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function login(LoginRequest $request): bool
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return true;
        }

        return false;
    }
}
