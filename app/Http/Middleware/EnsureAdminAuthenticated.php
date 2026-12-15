<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('admin_user_id');

        if ($request->session()->get('admin_authenticated') !== true || ! $userId || ! User::whereKey($userId)->where('role', 'admin')->exists()) {
            $request->session()->forget(['admin_authenticated', 'admin_user_id', 'admin_username']);

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
