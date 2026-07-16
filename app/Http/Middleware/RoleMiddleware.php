<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        $userRole = auth()->user()->role->name ?? '';
        
        $roles = explode('|', $role); // Support multiple roles separated by pipe, e.g. admin|bendahara

        if (!in_array($userRole, $roles) && $userRole !== 'superadmin') {
            \Illuminate\Support\Facades\Log::error('RoleMiddleware Abort', [
                'user_id' => auth()->id(),
                'expected_roles' => $roles,
                'actual_role' => $userRole,
            ]);
            abort(403, 'Unauthorized Access');
        }

        return $next($request);
    }
}
