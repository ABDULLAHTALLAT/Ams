<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * يسمح بالدخول للاعب فقط (لازم يكون له ملف لاعب مرتبط بحسابه).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class EnsurePlayer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if (!$user->player) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'حسابك غير مرتبط بملف لاعب. كلّم المدرب.']);
        }

        return $next($request);
    }
}
