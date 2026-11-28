<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // GET /password/change
    public function edit()
    {
        return view('change_password', ['email' => Auth::user()->email]);
    }

    // POST /password/update  (same as update_password.php)
    public function update(Request $request)
    {
        $user = Auth::user();

        $current = (string) $request->input('current', '');
        $password = (string) $request->input('password', '');
        $confirm = (string) $request->input('confirm', '');

        if ($current === '' || $password === '' || $confirm === '') {
            return response('Please fill in all the fields.');
        }

        // the current password must be correct
        if (!Hash::check($current, $user->password)) {
            return response('Current password is wrong.');
        }

        $error = AuthController::passwordError($password);
        if ($error !== null) {
            return response($error);
        }

        if ($password !== $confirm) {
            return response('Passwords do not match.');
        }

        if ($password === $current) {
            return response('The new password must be different from the current password.');
        }

        $user->update(['password' => Hash::make($password)]);
        $request->session()->regenerate();

        return response('OK');
    }
}
