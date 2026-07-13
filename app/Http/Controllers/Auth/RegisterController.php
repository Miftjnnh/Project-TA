<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'email'=>'required|email|unique:users',
            'nomor_hp'=>'required',
            'alamat'=>'required',
            'password'=>'required|min:6|confirmed'
        ]);

        User::create([
            'nama'=>$request->nama,
            'email'=>$request->email,
            'nomor_hp'=>$request->nomor_hp,
            'alamat'=>$request->alamat,
            'role'=>'pelanggan',
            'password'=>Hash::make($request->password)
        ]);

        return redirect('/login');
    }
}