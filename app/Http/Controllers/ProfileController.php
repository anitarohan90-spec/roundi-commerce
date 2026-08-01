<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
                $user->avatar = null;
            }

            $user->clearMediaCollection('avatars');
            $user->addMediaFromRequest('avatar')
                ->usingFileName($request->file('avatar')->getClientOriginalName())
                ->toMediaCollection('avatars');

            $user->save();
        }

        return back()->with('success', 'Avatar updated!');
    }
}
