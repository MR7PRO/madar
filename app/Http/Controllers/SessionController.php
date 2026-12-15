<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function language(Request $request): RedirectResponse
    {
        $input = $request->validate(['locale' => 'required|string|in:ar,en']);
        $request->session()->put('locale', $input['locale']);

        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => 'required|email|max:200', 'password' => 'required|string|max:255']);
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['email' => __('البريد الإلكتروني أو كلمة المرور غير صحيحة.')]);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
