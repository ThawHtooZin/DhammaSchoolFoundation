<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FirebaseAccountDeleter;
use App\Services\FirebaseIdTokenVerifier;
use App\Services\RegistrationCodeService;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class AuthController extends Controller
{
    public function requestRegistrationCode(Request $request, RegistrationCodeService $service): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'locale' => ['sometimes', 'string', 'in:en,my'],
        ]);

        if (! config('mail.mailers.resend_smtp.password')) {
            return response()->json(['message' => 'Registration is temporarily unavailable.'], 503);
        }

        $service->requestCode($validated['email'], $validated['locale'] ?? 'en');

        return response()->json(['message' => 'If the request is accepted, a code will be sent.'], 202);
    }

    public function register(Request $request, RegistrationCodeService $service): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('The password is too long.');
                    }
                },
            ],
        ]);

        $account = $service->complete($validated['name'], $validated['email'], $validated['password'], $validated['code']);
        $user = $account['user'];
        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return $this->userResponse($user, 'Account registered.', $account['created'] ? 201 : 200);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $users = User::whereRaw('LOWER(email) = ?', [Str::lower(trim($credentials['email']))])->limit(2)->get();
        $user = $users->count() === 1 ? $users->first() : null;

        if (! $user || ! $user->password || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return $this->userResponse($user, 'Login successful.');
    }

    public function googleLogin(Request $request, FirebaseIdTokenVerifier $verifier, FirebaseAccountDeleter $firebase): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string', 'max:16384'],
            'password' => ['nullable', 'string', 'max:1024'],
        ]);

        try {
            $claims = $verifier->verify($validated['id_token']);
        } catch (RuntimeException) {
            return response()->json(['message' => 'Google sign-in is temporarily unavailable.'], 503);
        }

        if ($claims === null) {
            return response()->json(['message' => 'The Google sign-in token is invalid.'], 401);
        }

        $uid = $claims['sub'];
        if ($firebase->wasDeleted($uid)) {
            return response()->json(['message' => 'Please sign in with Google again.'], 401);
        }

        $email = mb_strtolower($claims['email']);

        try {
            $result = DB::transaction(function () use ($uid, $email, $claims, $validated, $firebase): User|JsonResponse {
                $linkedUser = User::where('firebase_uid', $uid)->lockForUpdate()->first();
                if ($firebase->wasDeleted($uid)) {
                    return response()->json(['message' => 'Please sign in with Google again.'], 401);
                }
                if ($linkedUser !== null) {
                    if (! hash_equals($linkedUser->firebase_uid, $uid)) {
                        return response()->json(['message' => 'This Google account cannot be linked.'], 409);
                    }

                    return $linkedUser;
                }

                $matchingUsers = User::whereRaw('LOWER(email) = ?', [$email])
                    ->lockForUpdate()
                    ->limit(2)
                    ->get();

                if ($firebase->wasDeleted($uid)) {
                    return response()->json(['message' => 'Please sign in with Google again.'], 401);
                }

                if ($matchingUsers->count() > 1) {
                    return response()->json(['message' => 'This account cannot be linked automatically.'], 409);
                }

                $user = $matchingUsers->first();
                if ($user !== null) {
                    if ($user->firebase_uid !== null || ! $user->password) {
                        return response()->json(['message' => 'This account cannot be linked automatically.'], 409);
                    }

                    if (! isset($validated['password'])) {
                        return response()->json([
                            'code' => 'account_link_required',
                            'message' => 'Enter your account password to link Google.',
                        ], 409);
                    }

                    if (! Hash::check($validated['password'], $user->password)) {
                        return response()->json(['message' => 'The provided credentials are incorrect.'], 401);
                    }

                    $user->forceFill(['firebase_uid' => $uid, 'email_verified_at' => now()])->save();

                    return $user;
                }

                $name = is_string($claims['name'] ?? null) ? trim($claims['name']) : '';
                $user = User::create([
                    'name' => mb_substr($name !== '' ? $name : strstr($email, '@', true), 0, 255),
                    'email' => $email,
                    'firebase_uid' => $uid,
                    'password' => null,
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();

                return $user;
            });
        } catch (UniqueConstraintViolationException) {
            return response()->json(['message' => 'This account changed. Please sign in again.'], 409);
        }

        if ($result instanceof JsonResponse) {
            return $result;
        }

        Auth::guard('web')->login($result);
        $request->session()->regenerate();

        return $this->userResponse($result, 'Login successful.');
    }

    public function currentUser(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()->only(['id', 'name', 'email']),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout successful.',
        ]);
    }

    private function userResponse(User $user, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'user' => $user->only(['id', 'name', 'email']),
        ], $status);
    }
}
