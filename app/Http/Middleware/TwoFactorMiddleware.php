<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
//    public function handle(Request $request, Closure $next): Response
//    {
//        $user = auth()->user();
//        if (auth()->check() && $user->two_factor_code) {
//            if ($user->two_factor_expires_at < now()) {
//                $user->resetTwoFactorCode();
//                auth()->logout();
//                return redirect()->route('login')->withStatus('Your verification code expired. Please re-login.');
//            }
//            if (!$request->is('verify')){
//                return redirect()->route('verify.index');
//            }
//        }
//        return $next($request);
//    }
//
//
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->shouldCheckTwoFactor()) {
            return $next($request);
        }

        if ($this->isCodeExpired()) {
            return $this->handleExpiredCode();
        }

        if (! $this->isOnVerifyPage($request)) {
            return redirect()->route('verify.index');
        }

        return $next($request);
    }

    protected function shouldCheckTwoFactor(): bool {
        $user = auth()->user();
        return auth()->check() && $user->two_factor_code;
    }

    protected function isCodeExpired(): bool {
        return auth()->user()->two_factor_expires_at->isPast();
    }

    protected function handleExpiredCode(): Response {
        $user = auth()->user();
        $user->resetTwoFactorCode();
        auth()->logout();
        return redirect()->route('login')
            ->with('status', 'Your verification code expired. Please log in again');
    }

    protected function isOnVerifyPage(Request $request): bool
    {
        return $request->is('verify*');
    }
}
