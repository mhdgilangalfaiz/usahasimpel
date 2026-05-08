<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->status === 'banned') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda telah diblokir. Hubungi admin.']);
            }

            return $this->redirectByRole($user->role);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.register');
    }

    // Proses Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:8|confirmed',
            'phone'        => 'required|string|max:20',
            'role'         => 'required|in:buyer,seller',
            // Khusus seller
            'store_name'      => 'required_if:role,seller|string|max:255',
            'whatsapp_number' => 'required_if:role,seller|string|max:20',
            'store_city'      => 'required_if:role,seller|string|max:100',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Buat user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'role'     => $request->role,
            'status'   => 'active',
        ]);

        // Jika seller, buat profil toko
        if ($request->role === 'seller') {
            SellerProfile::create([
                'user_id'          => $user->id,
                'store_name'       => $request->store_name,
                'whatsapp_number'  => $request->whatsapp_number,
                'store_city'       => $request->store_city,
                'store_description'=> $request->store_description ?? '',
            ]);
        }

        Auth::login($user);
        return $this->redirectByRole($user->role);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Berhasil logout.');
    }

    // Helper: redirect berdasarkan role
    private function redirectByRole(string $role)
    {
        return match($role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            'buyer'  => redirect()->route('buyer.dashboard'),
            default  => redirect()->route('home'),
        };
    }
}
