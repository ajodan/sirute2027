<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $maintenance_mode = Setting::where('setting_key', 'maintenance_mode')->first()->setting_value ?? '0';

        if ($maintenance_mode === '1') {
            if (Auth::check() && Auth::user()->role_id != 1) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Sistem sedang dalam perbaikan (Maintenance). Hanya Superadmin yang dapat login saat ini.');
            }
        }

        return $next($request);
    }
}
