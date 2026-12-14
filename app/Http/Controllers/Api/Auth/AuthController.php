<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login Petugas.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Cari akun berdasarkan email.
        $user = User::where('email', $credentials['email'])->first();

        // Validasi email dan password.
        if (
            ! $user ||
            ! Hash::check($credentials['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak sesuai.'],
            ]);
        }

        // Pastikan akun aktif.
        if (! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
            ], 403);
        }

        // Pastikan pengguna memiliki role Petugas.
        if (! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini tidak memiliki akses sebagai Petugas.',
            ], 403);
        }

        // Buat token autentikasi Sanctum.
        $token = $user->createToken(
            'android-petugas',
            ['petugas']
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => 'petugas',
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ]);
    }

    /**
     * Logout Petugas.
     */
    public function logout(Request $request): JsonResponse
    {
        // Hapus token yang sedang digunakan.
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * Mengambil profil Petugas yang sedang login.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        // Pastikan akun masih aktif.
        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses sebagai Petugas.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data profil berhasil diambil.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'petugas',
                'is_active' => $user->is_active,
            ],
        ]);
    }
}
