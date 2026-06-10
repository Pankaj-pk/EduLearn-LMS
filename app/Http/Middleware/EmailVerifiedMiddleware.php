<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class EmailVerifiedMiddleware {
    public function handle(Request $request, Closure $next) {
        if (auth()->check() && !auth()->user()->email_verified) {
            return redirect()->route('verification.notice');
        }
        return $next($request);
    }
}
