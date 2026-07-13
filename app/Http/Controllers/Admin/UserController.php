<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = User::latest()->get();

        return view(
            'admin.user.index',
            compact('user')
        );
    }

    public function create()
    {
        return view(
            'admin.user.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6',
            'role'      => 'required'
        ]);

        User::create([
            'nama'      => $request->nama,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role
        ]);

        return redirect()
            ->route('user.index')
            ->with(
                'success',
                'User berhasil ditambahkan'
            );
    }

    public function show(User $user)
    {
        return view(
            'admin.user.show',
            compact('user')
        );
    }

    public function edit(User $user)
    {
        return view(
            'admin.user.edit',
            compact('user')
        );
    }

    public function update(
        Request $request,
        User $user
    ) {

        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email'
        ]);

        $user->update([
            'nama'  => $request->nama,
            'email' => $request->email,
            'role'  => $request->role
        ]);

        return redirect()
            ->route('user.index')
            ->with(
                'success',
                'User berhasil diperbarui'
            );
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with(
            'success',
            'User berhasil dihapus'
        );
    }
}