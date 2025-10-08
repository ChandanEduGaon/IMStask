<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    //
    public function register(Request $req)
    {
        $validated = $req->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:4',
        ]);

        if ($validated) {

            $user_exists = User::where('email', $validated['email'])->get();

            if ($user_exists->count()) {
                return back()->withErrors(['error' => 'Email already exists']);
            } else {
                User::create([
                    "name" => $validated['name'],
                    "email" => $validated['email'],
                    "password" => $validated['password'],
                ]);

                return response()->redirect(route('login'));
            }
        } else {
            return response()->json(["msg" => "All feilds are required"]);
        }
    }

    public function login(Request $req)
    {
        $validated = $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validated) {

            $user_exists = Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']]);

            if ($user_exists) {
                return redirect(route('home'));
            } else {
                return back()->withErrors(['error' => 'User not found']);
            }
        } else {
            return response()->json(["msg" => "All feilds are required"]);
        }
    }
    public function logout(Request $req)
    {

        Auth::logout();

        return redirect(route('home'));
    }
}
