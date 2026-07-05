<?php

use App\Http\Controllers\Auth\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (Request $request) {
    // sleep(2);
    // return Inertia::render('Home',['users'=>User::paginate(5)]);
    return Inertia::render(
        'Home', [
            'users' => User::when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', '%'.$request->search. '%');
        })->paginate(5)->withQueryString(),
        'searchTerm'=>$request->search,
        ]
    );
})->name('home');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/about', function () {
        return Inertia::render('About', ['user' => 'Rizwan']);
    })->name('about');
    // Route::inertia('/about', 'About',['user'=>'Rizwan'])->name('about');
    Route::get('/register', function () {
        return Inertia::render('Auth/Register', ['user' => 'Rizwan']);
    })->name('register');
    Route::post('/register', [UserController::class, 'store']);

    Route::get('/login', function () {
        return Inertia::render('Auth/Login');
    })->name('login');
    Route::post('/login', [UserController::class, 'login']);
});
