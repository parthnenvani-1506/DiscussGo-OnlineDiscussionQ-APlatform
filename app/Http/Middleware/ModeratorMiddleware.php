<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ModeratorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if (session()->has('admin_id')) {
                // If admin session is present, SyncAdminAuth will log them in on the next turn,
                // but let's ensure they are not bounced if Auth check is running
                $admin = \App\Models\Admin::find(session('admin_id'));
                if ($admin) {
                    $user = \App\Models\User::where('email', $admin->email)->first();
                    if ($user) {
                        Auth::login($user);
                    }
                }
            }
            if (!Auth::check()) {
                return redirect()->route('login')->with('error', 'Please log in to access this area.');
            }
        }

        if (!in_array(Auth::user()->role, ['moderator', 'admin']) && !session()->has('admin_id')) {
            abort(403, 'Moderator or Administrator access required.');
        }

        if (Auth::user()->is_suspended) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been suspended.');
        }

        return $next($request);
    }
}
