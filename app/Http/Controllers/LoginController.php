<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function loginUser (Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|unique:user,email',
            'password' => 'min:8',  
        ]);
    }
}
