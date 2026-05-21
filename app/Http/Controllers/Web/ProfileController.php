<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request) { return view('profile.edit', ['user' => $request->user()]); }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|min:8|confirmed',
        ]);
        $user = $request->user();
        if (!empty($data['password'])) $data['password'] = Hash::make($data['password']);
        else unset($data['password']);
        $user->update($data);
        return back()->with('success','Profile updated.');
    }
}
