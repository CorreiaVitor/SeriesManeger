<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function create() : View
    {
        return view('user.create');
    }

    public function store(RegisterFormRequest $request)
    {
        $data = $request->except('_token', '_method', 'password_confirmation');
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        Auth::login($user);

        return to_route('series');

    }

    
}
