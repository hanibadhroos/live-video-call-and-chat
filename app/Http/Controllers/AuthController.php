<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
class AuthController extends Controller
{
    public function getUser(Request $request){
        $user = $request->user();
        return response()->json($user);
    }


 public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|string|min:6',
        'gender' => 'required|string|in:man,woman',
        'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $avatarPath = $request->file('avatar')->store('avatars', 'public');

    $user = User::create([
        'id' => Str::uuid()->toString(),
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'gender' => $request->gender,
        'avatar' => $avatarPath,
    ]);


    event(new Registered($user));

    $token = $user->createToken('chatappToken')->plainTextToken;

    return response()->json(['user' => $user, 'chatappToken' => $token], 201);
}


    public function login(Request $request){
        $request->validate([
            'email'=>'required|string|email',
            'password'=>'required|string'
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json(['message'=>'invalid login details',401]);
        }

        $user= $request->user();
        $token= $user->createToken('chatappToken')->plainTextToken;
        return response()->json(['user'=>$user,'chatappToken'=>$token]);
    }

    public function logout(Request $request){
        $request->user()->tokens()->delete();
        return response()->json(['message'=>'Logged out']);
    }
}
