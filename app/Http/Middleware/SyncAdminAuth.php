<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class SyncAdminAuth
{
    /**
     * Ensure Admin session is synchronized with the live user authentication guard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('admin_id') && !Auth::check()) {
            $admin = Admin::find(session('admin_id'));
            if ($admin) {
                $user = User::updateOrCreate(
                    ['email' => $admin->email],
                    [
                        'user_name'         => $admin->username,
                        'password'          => $admin->password,
                        'role'              => 'admin',
                        'level'             => 'mentor',
                        'reputation'        => 10000,
                        'bio'               => 'System Administrator & Lead Architect of DiscussHub.',
                        'profile_image'     => 'default_profile.png',
                        'email_verified_at' => now(),
                    ]
                );

                if ($user->role !== 'admin') {
                    $user->update(['role' => 'admin']);
                }

                Auth::login($user);
            }
        }

        return $next($request);
    }
}
