<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => ['required', 'current_password'],
                'password' => ['required','min:8', Password::defaults(), 'confirmed','different:current_password'],
                'password_confirmation' => ['required','min:8','same:password']
            ], [
                'required' => 'Masukkan Kata Sandi.',
                'different' => 'Kata Sandi baru harus berbeda.',
                'min' => 'Kata Sandi minimal 8 karakter',
                'current_password.required' => 'Masukkan Kata Sandi sekarang.',
                'current_password.current_password' => 'Kata Sandi anda salah.',
                'password.required' => 'Masukkan Kata Sandi baru.',
                'password.confirmed' => 'Konfirmasi Kata Sandi baru anda.',
                'same' => 'Kata Sandi baru tidak sama'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $request->user()->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'success change password',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
