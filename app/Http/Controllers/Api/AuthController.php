<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Pendaftaran user baru dan pembuatan token Passport.
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:55',
            'email' => 'email|required|unique:users',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // Membuat token Passport
        $token = $user->createToken('AuthToken')->accessToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    // ---

    /**
     * Login user dan pembuatan token.
     */
    public function login(Request $request)
    {
        $loginData = $request->validate([
            'email' => 'email|required',
            'password' => 'required'
        ]);

        // 1. Verifikasi kredensial menggunakan Guard 'web'
        // Guard 'web' menggunakan driver session/eloquent yang mendukung attempt().
        if (!Auth::guard('web')->attempt($loginData)) { // PERBAIKAN UTAMA: Menggunakan guard 'web'
            return response()->json([
                'message' => 'Invalid Credentials. Cek email dan password Anda.'
            ], 401);
        }

        // 2. Jika kredensial valid, ambil objek user
        // Karena otentikasi berhasil di Guard 'web', kita bisa mengambil user() dari Auth tanpa guard eksplisit
        // atau menggunakan model User::where('email', $loginData['email'])->first();
        $user = Auth::guard('web')->user();

        // 3. Buat token Passport menggunakan objek user yang sudah terotentikasi
        // Catatan: Setelah ini, user API akan menggunakan token, bukan session.
        $token = $user->createToken('AuthToken')->accessToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // ---

    /**
     * Logout user (mencabut token).
     */
    public function logout(Request $request)
    {
        // Mencabut token saat ini (mengasumsikan request sudah diautentikasi oleh auth:api middleware)
        // $request->user() sudah mengembalikan user yang diautentikasi oleh API Guard.
        if ($request->user()) {
            $request->user()->token()->revoke();
            return response()->json([
                'message' => 'Successfully logged out'
            ]);
        }
        
        return response()->json([
            'message' => 'User not authenticated'
        ], 401);
    }
}