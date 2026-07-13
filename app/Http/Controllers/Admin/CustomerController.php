<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'pelanggan')
            ->latest()
            ->get();

        return view('admin.pelanggan.index', compact('customers'));
    }
}