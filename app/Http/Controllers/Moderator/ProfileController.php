<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\ModerationAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the moderator's profile and activity overview.
     */
    public function index(): View
    {
        $user = auth()->user();

        $totalActions = ModerationAction::where('moderator_id', $user->id)->count();
        $questionsRemoved = ModerationAction::where('moderator_id', $user->id)->where('action_type', 'remove_question')->count();
        $answersRemoved = ModerationAction::where('moderator_id', $user->id)->where('action_type', 'remove_answer')->count();
        $warningsIssued = ModerationAction::where('moderator_id', $user->id)->where('action_type', 'warn_user')->count();
        $suspensionsExecuted = ModerationAction::where('moderator_id', $user->id)->where('action_type', 'suspend_user')->count();
        $dismissedReports = ModerationAction::where('moderator_id', $user->id)->whereIn('action_type', ['dismiss_report', 'dismiss_flag'])->count();

        $recentActions = ModerationAction::where('moderator_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('moderator.profile', compact(
            'user',
            'totalActions',
            'questionsRemoved',
            'answersRemoved',
            'warningsIssued',
            'suspensionsExecuted',
            'dismissedReports',
            'recentActions'
        ));
    }

    /**
     * Update the moderator's personal profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'user_name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique('users', 'user_name')->ignore($user->id),
            ],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:500'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data = [
            'user_name' => trim($request->user_name),
            'city' => trim($request->city),
            'bio' => trim($request->bio),
        ];

        // Handle profile photo upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profiles'), $fileName);
            $data['profile_image'] = $fileName;
        }

        $user->update($data);

        return redirect()->route('moderator.profile.index')->with('success', 'Moderator profile details updated successfully.');
    }

    /**
     * Update the moderator's account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'The provided current password does not match our records.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('moderator.profile.index')->with('success', 'Moderator account password updated successfully.');
    }
}

