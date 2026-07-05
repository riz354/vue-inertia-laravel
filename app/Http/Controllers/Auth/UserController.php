<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());

        $fields =  $request->validate([
            'name' => 'required',
            'email' => 'required| email',
            'password' => 'required',
            // 'avatar' => ['file', 'nullable', 'max:300'],
        ]);

        // if ($request->hasFile('avatar')) {
        //     $fields['avatar'] =  Storage::disk('public')->put('avatars', $request->avatar);
        // }

        $user =  User::create($fields);

        Auth::login($user);

        return redirect()->route('home')->with('success','user created successfully');
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $fields =  $request->validate([
            'email' => 'required| email',
            'password' => 'required',
        ]);

        if (Auth::attempt($fields, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }


        return back()->withErrors([
            'email' => 'The provide credentials dont match in our records'
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
