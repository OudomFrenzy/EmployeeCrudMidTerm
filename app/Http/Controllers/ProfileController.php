<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // SAFETY CHECK (THIS PREVENTS YOUR ERROR)
        if (!$user instanceof User) {
            return redirect()->back()->with('error', 'User not found');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('photo')) {

            $file = $request->file('photo');
            $filename = time().'.'.$file->getClientOriginalExtension();

            if (!file_exists(public_path('uploads'))) {
                mkdir(public_path('uploads'), 0777, true);
            }

            if ($user->photo && file_exists(public_path('uploads/'.$user->photo))) {
                unlink(public_path('uploads/'.$user->photo));
            }

            $file->move(public_path('uploads'), $filename);

            $user->photo = $filename;
        }

        $user->save(); // ✅ NOW SAFE

        return back()->with('success', 'Profile updated successfully');
    }
}