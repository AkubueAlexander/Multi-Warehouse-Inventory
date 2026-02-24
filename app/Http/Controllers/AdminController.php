<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function deleteOldPhoto($oldPhotoPath)
    {
        $fullPath = public_path($oldPhotoPath);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Make it nullable
            'phone' => 'required|string',
            'address' => 'required|string|max:255',
        ]);


        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $oldPhotoPath = $user->photo;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = public_path('upload/user_images');

            if (!file_exists($path)) {
                mkdir($path, 0755, true); // create folder recursively
            }

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
            $user->photo = 'upload/user_images/' . $filename;


            if ($oldPhotoPath && $oldPhotoPath !== $filename) {
                $this->deleteOldPhoto($oldPhotoPath);
            }
        }
        $user->save();

        $notification = array(
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();


        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors([
                'old_password' => 'The provided old password does not match our records.'
            ]);
        }
        $user->password = Hash::make($request->new_password);
        $user->save();

        Auth::logout();

        $notification = array(
            'message' => 'Password Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('login')->with($notification);
    }
}
