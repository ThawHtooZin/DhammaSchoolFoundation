<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PasswordResetCodeService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PasswordResetController extends Controller
{
    public function requestCode(Request $request, PasswordResetCodeService $service): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'locale' => ['sometimes', 'string', 'in:en,my'],
        ]);

        if (! config('mail.mailers.resend_smtp.password')) {
            return response()->json(['message' => 'Password reset is temporarily unavailable.'], 503);
        }

        $service->requestCode($data['email'], $data['locale'] ?? 'en');

        return response()->json(['message' => 'If an account exists, a reset code will be sent.']);
    }

    public function reset(Request $request, PasswordResetCodeService $service): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'max:72', 'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('The password is too long.');
                    }
                },
            ],
        ]);

        if (! $service->reset($data['email'], $data['code'], $data['password'])) {
            return response()->json([
                'message' => 'The code is invalid or expired.',
                'errors' => ['code' => ['The code is invalid or expired.']],
            ], 422);
        }

        return response()->json(['message' => 'Password reset successfully.']);
    }
}
