<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
   public function index()
   {
      return view('login.index');
   }

   public function store(LoginFormRequest $request)
   {
      if (Auth::attempt($request->except('_token', '_method'))) {
         $request->session()->regenerate();
         return redirect()->intended('series.index');
      }

      return redirect()->back()->withErrors('Email ou senha incorreta');
   }

   public function logout()
   {
      Auth::logout();

      return to_route('login');
   }
}
