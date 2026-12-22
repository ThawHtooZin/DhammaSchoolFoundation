<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AccountDeletionCodeService;
use App\Services\AccountDeletionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class AccountDeletionController extends Controller
{
    public function requestCode(Request $request, AccountDeletionCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'locale' => ['sometimes', 'string', 'in:en,my'],
        ]);

        if (! config('mail.mailers.resend_smtp.password')) {
            return response()->json(['message' => 'Email verification is temporarily unavailable.'], 503);
        }

        $codes->requestCode($data['email'], $data['locale'] ?? 'en');

        return response()->json(['message' => 'If an account exists, a verification code will be sent.']);
    }

    public function verify(Request $request, AccountDeletionCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ]);

        $token = $codes->verify($data['email'], $data['code']);
        if ($token === null) {
            return response()->json(['message' => 'The code is invalid or expired.'], 422);
        }

        return response()->json(['token' => $token]);
    }

    public function confirm(Request $request, AccountDeletionCodeService $codes, AccountDeletionService $deletion): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:64', 'alpha_num']]);
        $sessionUserId = $request->hasSession() ? $request->user('web')?->getAuthIdentifier() : null;

        try {
            $deleted = $codes->confirm($data['token'], $deletion);
        } catch (HttpException $error) {
            throw $error;
        } catch (Throwable $error) {
            Log::error('Account deletion failed.', [
                'exception_type' => $error::class,
                'error_code' => (string) $error->getCode(),
            ]);

            return response()->json(['message' => 'Account deletion is temporarily unavailable. Please try again.'], 503);
        }

        if ($deleted === null) {
            return response()->json(['message' => 'Verification has expired. Please request a new code.'], 422);
        }

        if ($sessionUserId !== null && (int) $sessionUserId === $deleted) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json(['message' => 'Your account has been deleted.']);
    }
}
