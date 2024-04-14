<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles_with_access): Response
    {
        if (in_array(Auth::user()->role_id, $roles_with_access)) {
            return $next($request);
        }

        alert('Отказано в доступе.', 'warning');
        return redirect(RouteServiceProvider::HOME);
    }
}
