<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the administrative profile & security dashboard.
     */
    public function index(): View
    {
        $adminId = session('admin_id');
        $admin = Admin::findOrFail($adminId);

        $recentLogs = AuditLog::where('admin_id', $admin->id)
            ->latest()
            ->take(10)
            ->get();

        $totalActions = AuditLog::where('admin_id', $admin->id)->count();

        $lastLogin = AuditLog::where('admin_id', $admin->id)
            ->where('action', 'login')
            ->latest()
            ->skip(1)
            ->first() ?? AuditLog::where('admin_id', $admin->id)
            ->where('action', 'login')
            ->latest()
            ->first();

        return view('admin.profile.index', compact('admin', 'recentLogs', 'totalActions', 'lastLogin'));
    }

    /**
     * Update administrative identity and credentials.
     */
    public function update(Request $request): RedirectResponse
    {
        $adminId = session('admin_id');
        $admin = Admin::findOrFail($adminId);

        $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],
            'email' => [
                'required',
                'email',
                'max:191',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
        ]);

        $oldUsername = $admin->username;
        $oldEmail = $admin->email;

        $admin->update([
            'username' => trim($request->username),
            'email' => trim($request->email),
        ]);

        // Update active session values so navbar reflects changes immediately
        session([
            'admin_name' => $admin->username,
            'admin_email' => $admin->email,
        ]);

        AuditLog::create([
            'admin_id' => $admin->id,
            'action' => 'update_profile',
            'details' => "Updated administrative profile details (from '{$oldUsername}' / '{$oldEmail}' to '{$admin->username}' / '{$admin->email}').",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.profile.index')->with('success', 'Admin profile details updated successfully.');
    }

    /**
     * Update the administrative password with current password verification.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $adminId = session('admin_id');
        $admin = Admin::findOrFail($adminId);

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors([
                'current_password' => 'The provided current password does not match our records.',
            ]);
        }

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        AuditLog::create([
            'admin_id' => $admin->id,
            'action' => 'change_password',
            'details' => 'Administrative account password was changed successfully.',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.profile.index')->with('success', 'Administrative password updated successfully.');
    }
}

