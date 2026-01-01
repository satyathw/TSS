<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjual;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('penjual.login');
    }

    public function login(Request $request)
    {
        $penjual = Penjual::where('nama_penjual', $request->nama_penjual)
                          ->where('password', $request->password)
                          ->first();

        if ($penjual) {
            session(['penjual' => $penjual->id_penjual]);
            return redirect('/penjual/dashboard');
        }

        return back()->with('error', 'Login gagal!');
    }

    public function logout()
    {
        session()->forget('penjual');
        return redirect('/penjual/login');
    }
}
