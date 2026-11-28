<?php

namespace App\Http\Controllers;

use App\Mail\ActivationMail;
use App\Mail\NewPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AuthController extends Controller
{
    // returns an error text if the password is not strong enough, otherwise null
    public static function passwordError(string $password): ?string
    {
        if (strlen($password) < 6 || strlen($password) > 50) {
            return 'Password must be between 6 and 50 characters.';
        }
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
            return 'Password must contain an uppercase letter, a lowercase letter, a number and a special character.';
        }
        return null;
    }

    // POST /login  -> answers "OK" or an error text (same as login.php)
    public function login(Request $request)
    {
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        if ($email === '' || $password === '') {
            return response('Please fill in all the fields.');
        }

        $user = User::where('email', $email)->first();

        // Hash::check() = password_verify()
        if (!$user || !Hash::check($password, $user->password)) {
            return response('Wrong email or password.');
        }

        if (!$user->is_active) {
            return response('Your account is not activated. Open the link sent to your email first.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response('OK');
    }

    // GET /logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // POST /register  (same as register.php)
    public function register(Request $request)
    {
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');
        $confirm = (string) $request->input('confirm', '');

        if ($email === '' || $password === '' || $confirm === '') {
            return response('Please fill in all the fields.');
        }

        // a. username must be a valid email address
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            return response('invalid email address');
        }

        // b. password rules
        $error = self::passwordError($password);
        if ($error !== null) {
            return response($error);
        }

        // c. confirm password
        if ($password !== $confirm) {
            return response('Passwords do not match.');
        }

        try {
            $hash = Hash::make($password);
            $token = bin2hex(random_bytes(32));

            $user = User::where('email', $email)->first();

            if ($user && $user->is_active) {
                return response('This email is already registered. Please login.');
            }

            if ($user) {
                // registered before but never activated: save the new password and a new link
                $user->update(['password' => $hash, 'token' => $token]);
            } else {
                User::create([
                    'email' => $email,
                    'password' => $hash,
                    'is_active' => false,
                    'token' => $token,
                ]);
            }
        } catch (Throwable $e) {
            return response('error: ' . $e->getMessage());
        }

        // send the activation link to the email
        try {
            $link = route('activate', ['token' => $token]);
            Mail::to($email)->send(new ActivationMail($link));
            return response('OK');
        } catch (Throwable $e) {
            return response('Account saved but the activation email was not sent: ' . $e->getMessage());
        }
    }

    // GET /activate/{token}  (same as activate.php)
    public function activate(string $token)
    {
        $ok = false;

        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            $message = 'Invalid activation link.';
        } else {
            try {
                $user = User::where('token', $token)->where('is_active', false)->first();

                if ($user) {
                    $user->update(['is_active' => true, 'token' => null]);
                    $message = 'Your account is activated. You can now login.';
                    $ok = true;
                } else {
                    $message = 'This link is invalid or already used.';
                }
            } catch (Throwable $e) {
                $message = 'error: ' . $e->getMessage();
            }
        }

        return view('activate', ['message' => $message, 'ok' => $ok]);
    }

    // POST /forgot  (same as forgot.php) - sends a random number (5 to 20 digits) as new password
    public function forgot(Request $request)
    {
        $email = trim((string) $request->input('email', ''));

        if ($email === '') {
            return response('Please enter your email.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response('No account found with this email.');
        }

        if (!$user->is_active) {
            return response('This account is not activated yet. Open the activation link sent to your email first.');
        }

        $length = random_int(5, 20);
        $newPassword = '';
        for ($i = 0; $i < $length; $i++) {
            $newPassword .= random_int(0, 9);
        }

        DB::beginTransaction();
        try {
            $user->update(['password' => Hash::make($newPassword)]);
            Mail::to($email)->send(new NewPasswordMail($newPassword));
            DB::commit();
            return response('OK');
        } catch (Throwable $e) {
            // email failed: keep the old password
            DB::rollBack();
            return response('The email was not sent: ' . $e->getMessage());
        }
    }
}
