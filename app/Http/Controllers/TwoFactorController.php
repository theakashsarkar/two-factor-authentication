<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SendTwoFactorCode;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Nette\Schema\ValidationException;

class TwoFactorController extends Controller
{
    public function index(): View {
        return view('auth.login');
    }

    public  function store(Request $request): ValidationException | RedirectResponse | string
    {
        $request->validate([
           'two_factor_code' => ['integer', 'required'],
        ]);
        $user = auth()->user();
        if (!$this->checkTwoFactorCode())
        {
            throw ValidationException::withMessages([
                'two_factor_code' => __("the code you entered doesn't match our records")
            ]);
        }

        $user->resetTwoFactorCode();
        return 'login';
    }

    protected  function checkTwoFactorCode(Request $request): bool
    {
        $user = auth()->user();
        return $request->input('two_factor_code') === $user->two_factor_code;
    }

    public function resend(): RedirectResponse {
        $user = auth()->user();
        $user->generateTwoFactorCode();
        $user->notify(new SendTwoFactorCode());
        return redirect()->back()->withStatus("Code has been sent again");
    }
}
