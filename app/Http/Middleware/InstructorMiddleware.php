<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class InstructorMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check() || !in_array(auth()->user()->role, ['instructor','admin'])) {
            return redirect()->route('login')->with('error','Instructor access required.');
        }
        return $next($request);
    }
}
