<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Login dengan email & password, return JWT token via Cookie
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (! $token = $this->guard()->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Email atau password salah'
            ], 401);
        }

        // Simpan token di HttpOnly cookie
        return $this->respondWithToken($token, 'Login berhasil')
            ->cookie(
                'access_token',   // nama cookie
                $token,           // value
                $this->guard()->factory()->getTTL(), // expired (menit)
                '/',              // path
                null,             // domain (null = default)
                false,            // secure (true kalau HTTPS)
                true              // httpOnly
            );
    }

    /**
     * Get user yang sedang login
     */
    public function me()
    {
        $user = $this->guard()->user();

        return response()->json([
            'success' => true,
            'message' => 'Profile user berhasil diambil',
            'data'    => [
                'user' => $user,
                'role' => $user->role
            ]
        ]);
    }

    /**
     * Logout & hapus cookie
     */
    public function logout()
    {
        $this->guard()->logout();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil logout'
        ])->cookie('access_token', '', -1); // hapus cookie
    }

    /**
     * Refresh token & perbarui cookie
     */
    public function refresh()
    {
        $newToken = $this->guard()->refresh();

        return $this->respondWithToken($newToken, 'Token berhasil diperbarui')
            ->cookie(
                'access_token',
                $newToken,
                $this->guard()->factory()->getTTL(),
                '/',
                null,
                false,
                true
            );
    }

    /**
     * Format respons token (untuk debug/FE, tetap kirim JSON juga)
     */
    protected function respondWithToken($token, $message = '')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => [
                'access_token' => $token, // masih dikirim JSON, opsional
                'token_type'   => 'bearer',
                'expires_in'   => $this->guard()->factory()->getTTL() * 60,
                'user'         => $this->guard()->user()
            ]
        ]);
    }

    /**
     * Helper ambil guard JWT
     */
    protected function guard()
    {
        return Auth::guard('api');
    }
}
