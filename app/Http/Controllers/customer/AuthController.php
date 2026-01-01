<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =====================
    // FORM
    // =====================
    public function loginForm()
    {
        return view('customer.login');
    }

    public function registerForm()
    {
        return view('customer.register');
    }

    // =====================
    // REGISTER
    // =====================
    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:customer,email',
            'no_hp'    => 'required',
            'alamat'   => 'required',
            'password' => 'required|confirmed|min:3',
        ]);

        $customer = Customer::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
        ]);

        session(['customer' => $customer->id_customer]);

        return redirect('/');
    }

    // =====================
    // LOGIN
    // =====================
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if ($customer && Hash::check($request->password, $customer->password)) {
            session(['customer' => $customer->id_customer]);
            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout()
    {
        session()->forget('customer');
        return redirect('/login');
    }
}
