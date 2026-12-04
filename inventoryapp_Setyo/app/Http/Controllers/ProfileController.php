<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('profile.tampil', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'age' => 'required|integer|min:1|max:120',
            'bio' => 'required|string|max:1000',
        ]);

        $user = Auth::user();

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'age' => $request->input('age'),
                'bio' => $request->input('bio'),
            ]
        );

        return redirect('/profile')->with('success', 'Berhasil Simpan Profile!');
    }
}