<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class CaptchaRegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        $a = rand(1, 10);
        $b = rand(1, 10);
        session(['captcha_a' => $a, 'captcha_b' => $b, 'captcha_q' => "$a + $b"]);
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'captcha'  => ['required', 'integer'],
        ]);

        $correct = session('captcha_a') + session('captcha_b');
        if ((int)$request->captcha !== $correct) {
            return back()->withErrors(['captcha' => 'Неверный ответ на вопрос'])->withInput();
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(\App\Providers\RouteServiceProvider::HOME);
    }
}