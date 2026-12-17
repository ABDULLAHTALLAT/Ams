<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * يسمح بالدخول للأدمن (المدرب) فقط، واللاعب بيتحوّل لداشبورده.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }
        if (!$user->isAdmin()) {
            return redirect()->route('player.dashboard');
        }

        return $next($request);
    }
}
