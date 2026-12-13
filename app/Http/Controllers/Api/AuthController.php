<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Controller autentikasi API menggunakan Laravel Sanctum Personal Access Token.
 */
class AuthController extends Controller
{
    /**
     * Autentikasi pengguna dengan email & password, lalu terbitkan token Sanctum.
     */
    public function login(Request $request): JsonResponse
    {
        $cred = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($cred)) {
            return response()->json([
                'status'  => 'gagal',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $user  = Auth::user();
        $token = $user->createToken('postman')->plainTextToken;

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Login berhasil.',
            'token'   => $token,
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    /**
     * Cabut (hapus) token Sanctum yang sedang digunakan pada permintaan ini.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Logout berhasil.',
        ], 200);
    }
}
