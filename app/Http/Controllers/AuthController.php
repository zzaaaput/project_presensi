<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        // Coba login
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah.'
            ], 401);
        }

        // Ambil user
        $user = Auth::user();

        // Buat token (pakai Sanctum)
        $token = $user->createToken('appKu')->accessToken;

        // Kirimkan response JSON
        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $token
        ], 200);
    }

    public function check(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $data = [
                'user' => $user
            ];
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
    }

    public function logout(Request $request)
    {
        $auth = auth('api');

        try {
            if ($auth->check()) {
                $auth->user()->token()->revoke();
                $auth->user()->token()->delete();
                $pesan = [
                    'status' => true,
                    'pesan' => 'Logout berhasil.'
                ];
                $code = 200;
            } else {
                $pesan = [
                    'status' => false,
                    'pesan' => 'Sedang tidak login.'
                ];
                $code = 401;
            }
        } catch (Exception $e) {
            $pesan = [
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat logout.',
            ];
            $code = 500;
        }
        return response()->json($pesan, $code);
    }
}