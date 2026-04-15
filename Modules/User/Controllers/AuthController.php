<?php

namespace Modules\User\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\User\Services\LoginService;
use Modules\User\Services\LogoutService;
use Modules\User\Services\RegisterService;
use Modules\User\Requests\LoginRequest;
use Modules\User\Requests\RegisterRequest;


class AuthController extends Controller
{
    public function __construct(
        private LoginService $loginService,
        private RegisterService $registerService,
        private LogoutService $logoutService
    ) {
    }

    public function showLoginForm()
    {
        return view('user::login');
    }

    public function login(LoginRequest $request)
    {
        if ($this->loginService->login($request)) {
            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegisterForm()
    {
        return view('user::register');
    }

    public function register(RegisterRequest $request)
    {
        $this->registerService->register($request);
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        $this->logoutService->logout($request);
        return redirect()->route('home');
    }
}
