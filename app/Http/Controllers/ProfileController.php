<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProfileController extends Controller
{
    // @desc    update profile info 
    // @route   PUT /profile

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'avatar' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048'
        ]);

        if ($request->filled('email') && $request->input('email') !== $user->email) {
            return back()->withErrors(['email' => __('Use Settings to confirm a new email address.')])->withInput();
        }

        $avatarPath = $request->file('avatar')?->store('avatars', 'public');
        if ($request->hasFile('avatar') && !$avatarPath) {
            return back()->withErrors(['avatar' => __('Your avatar could not be uploaded. Please try again.')])->withInput();
        }

        try {
            $oldAvatar = DB::transaction(function () use ($user, $validatedData, $avatarPath) {
                $profile = User::lockForUpdate()->findOrFail($user->id);
                $oldAvatar = $profile->avatar;
                $profile->fill([
                    'name' => $validatedData['name'],
                    'location' => $validatedData['city'] ?? null,
                    'latitude' => $validatedData['latitude'] ?? null,
                    'longitude' => $validatedData['longitude'] ?? null,
                ]);
                if ($avatarPath) {
                    $profile->avatar = $avatarPath;
                }
                $profile->save();

                return $oldAvatar;
            });
        } catch (Throwable $error) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            throw $error;
        }

        if ($avatarPath && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return to_route($request->routeIs('settings.profile') ? 'settings.index' : 'dashboard.index')
            ->with('success', __('Profile info updated!'));
    }
}
