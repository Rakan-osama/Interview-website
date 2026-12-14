<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    private const PASSWORD = 'required|string|confirmed|min:12|max:72';

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:254|unique:users,email',
            'password' => self::PASSWORD,
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return to_route('dashboard');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:254', Rule::unique('users')->ignore($user)],
            'current_password' => 'required|current_password',
        ]);
        if ($data['email'] !== $user->email) {
            Password::deleteToken($user);
            $user->email_verified_at = null;
        }
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();
        $request->session()->regenerate();

        return to_route('profile')->with('status', 'Profile saved.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => self::PASSWORD.'|different:current_password',
        ]);
        $this->replacePassword($request->user(), $data['password']);
        Password::deleteToken($request->user());
        $request->session()->regenerate();

        return to_route('profile')->with('status', 'Password changed.');
    }

    public function forgot(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email|max:254']);
        Password::sendResetLink($data);

        return back()->with('status', 'If an account matches, a reset link will be sent.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email|max:254',
            'token' => 'required|string',
            'password' => self::PASSWORD,
        ]);
        $status = DB::transaction(function () use ($data) {
            User::where('email', $data['email'])->lockForUpdate()->first();

            return Password::reset($data, function (User $user, string $password) {
                $this->replacePassword($user, $password);
                event(new PasswordReset($user));
            });
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'This reset link is invalid or expired.']);
        }

        return to_route('login')->with('status', 'Password reset. Sign in with your new password.');
    }

    private function replacePassword(User $user, string $password): void
    {
        $user->password = $password;
        $user->setRememberToken(Str::random(60));
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();
    }
}
