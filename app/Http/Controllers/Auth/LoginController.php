<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Display the CMS administrator login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate an administrator by username (or email) and password.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $identifier = Str::lower(trim($request->string('username')->toString()));
        $password = $request->string('password')->toString();

        $user = User::query()
            ->whereRaw('LOWER(username) = ?', [$identifier])
            ->orWhereRaw('LOWER(email) = ?', [$identifier])
            ->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.beranda.edit'));
    }

    /**
     * Log the authenticated administrator out of the CMS.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah keluar dari Panel Admin CMS.');
    }
}
