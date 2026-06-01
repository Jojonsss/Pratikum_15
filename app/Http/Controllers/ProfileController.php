<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Pastikan user punya data profile
        $user->profile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => null,
                'avatar' => null,
                'phone' => null,
            ]
        );

        $user->load('profile');

        return view('admin.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio'   => 'nullable|string|max:1000',
        ]);

        // Update nama user
        $user->update([
            'name' => $request->name,
        ]);

        // Update / buat profile user
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $request->phone,
                'bio'   => $request->bio,
            ]
        );

        return redirect()->route('profile.edit')
            ->with('success', 'Profil penulis berhasil diperbarui.');
    }
}