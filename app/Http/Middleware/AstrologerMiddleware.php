<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AstrologerMiddleware
{
    /**
     * Handle an incoming request for astrologer (provider) endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated.',
                'error_code' => 'UNAUTHENTICATED'
            ], 401);
        }

        // Strict role validation
        if ($user->user_type !== 'astrologer') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. This account is not registered as an Astrologer. Please use the Astology Consumer app.',
                'error_code' => 'ROLE_MISMATCH_USER'
            ], 403);
        }

        $user->loadMissing('astrologer');

        if (!$user->astrologer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Astrologer profile not found for this account.',
                'error_code' => 'ASTROLOGER_PROFILE_NOT_FOUND'
            ], 403);
        }

        if ($user->astrologer->status !== \App\Models\Astrologer::STATUS_APPROVED) {
            $token = $user->currentAccessToken();
            if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
                $token->delete();
            }

            $status = $user->astrologer->status;
            [$errorCode, $message] = match ($status) {
                \App\Models\Astrologer::STATUS_PENDING => [
                    'ACCOUNT_PENDING_APPROVAL',
                    'Your account is pending admin approval. Please wait until it is approved.',
                ],
                \App\Models\Astrologer::STATUS_REJECTED => [
                    'ACCOUNT_REJECTED',
                    'Your astrologer application has been rejected. Please contact support.',
                ],
                \App\Models\Astrologer::STATUS_SUSPENDED => [
                    'ACCOUNT_SUSPENDED',
                    'Your astrologer account has been suspended. Please contact support.',
                ],
                default => [
                    'ACCOUNT_NOT_APPROVED',
                    'Your account is not approved yet. Please wait for admin approval.',
                ],
            };

            return response()->json([
                'status' => 'error',
                'error_code' => $errorCode,
                'message' => $message,
            ], 403);
        }

        return $next($request);
    }
}
