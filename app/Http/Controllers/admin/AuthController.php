<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function create()
    {
        $restaurant = Restaurant::first();
        if($restaurant){
            $logo = $restaurant->logo;
        }

        return view('login',[
            'logo' => $logo
        ]);
    }
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']

        ]);
        if (!Auth::attempt($data)) {
            return back()->withErrors([
                'wrong-credentials' => 'The provided credentials do not match our records.'
            ]);
        }
        Session::regenerateToken();
        return redirect()->route('admin.dashboard');
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
