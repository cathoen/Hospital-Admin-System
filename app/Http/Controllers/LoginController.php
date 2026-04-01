<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Perawat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function indexAdmin()
    {
        return view('admin.login', [
            'title' => 'Login Page'
        ]);
    }

    public function index(Request $request) {
        return view('perawat.login', [
            'title' => 'Login Page'
        ]);
    }

    public function loginAdmin(Request $request)
    {
        $validate = $request->validate([
            'username' => 'required|string|exists:admins,username|',
            'password' => 'required|string|'
        ]);

        $pass = Admin::where('username', $validate['username'])->first()->password;

        if (Hash::check($validate['password'], $pass)) {
            session([
                'user' => true,
                'priviledge' => 1
            ]);
            return redirect()->route('admin.perawat');
        } else {
            return back()->with('error', 'Password Salah');
        }
    }

    public function login(Request $request) {
        $validate = $request->validate([
            'username' => 'required|string|exists:perawats,username|',
            'password' => 'required|string|'
        ]);

        $id_perawat = Perawat::where('username', $validate['username'])->first()->id;
        $pass = Perawat::where('username', $validate['username'])->first()->password;

        if (Hash::check($validate['password'], $pass)) {
            session([
                'perawat' => $id_perawat,
                'user' => true,
                'priviledge' => 0
            ]);
            return redirect()->route('perawat.index');
        } else {
            return back()->with('error', 'Password Salah');
        }
    }

    public function logout() {
        if (session('priviledge') == 0) {
            $route = 'login';
        } else if (session('priviledge') == 1) {
            $route = 'admin.login';
        }

        session()->forget('user');
        session()->forget('priviledge');

        return redirect()->route($route);
    }
}
