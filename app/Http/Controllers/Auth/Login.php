<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class Login extends Controller
{
    public function __invoke(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $credentials = [
            'USERID' => $validated['USERID'],
            'password' => strtoupper($validated['password']),
            'STATUS' => 1,
        ];

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['USERID' => 'Invalid credentials.'])
                ->onlyInput('USERID');
        }

        $request->session()->regenerate();

        return redirect()->intended('/ccr');
    }
}
