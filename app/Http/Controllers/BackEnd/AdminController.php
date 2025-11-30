<?php

namespace App\Http\Controllers\BackEnd;

use App\Models\User;
use App\Http\Requests\AuthRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class AdminController
{

    public function index()
    {
        return view('backend.login.login');
    }

    /**
     * Admin girişi
     */
    public function login(AuthRequest $request): RedirectResponse
    {


        $credentials = $request->only('email', 'password');


        $user = User::where('email', $credentials['email'])->first();

        // Kullanıcı yoksa veya şifre hatalıysa
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'E-posta veya şifre hatalı.',
            ])->withInput();
        }


        Auth::login($user);

        // Giriş başarılı → Admin paneline yönlendir
        return redirect()->route('back-dashboard')
                         ->with('success', 'Hoş geldiniz, '.$user->name.'!');
    }

    /**
     * Admin çıkışı
     */
    public function logout(): RedirectResponse
    {
        Auth::logout();

        return redirect()->route('back-loginpage')->with('success', 'Başarıyla çıkış yaptınız.');
    }

    public function createUser()
{
    $user = new User();
    $user->name = 'Khuliyevs';
    $user->email = 'khuliyevs@gmail.com';
    $user->password = Hash::make('1234'); // Şifre daima hashlenmeli!
    $user->save();

    return "Kullanıcı başarıyla eklendi!";
}
}
