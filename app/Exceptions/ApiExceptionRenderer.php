<?php

namespace App\Exceptions;

use App\Support\Api\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * ধাপ N — an API client never receives an HTML error page.
 *
 * Laravel's default handler answers `Accept: application/json` with JSON, but an app that
 * forgets the header (a first Flutter build often does) would get a redirect to /login or a
 * Blade error screen, and the client's parser would report "unknown error" for every failure.
 * Anything under `/api/` is therefore answered here, always in the one envelope:
 *
 *   {"error": {"code": "…", "message": "…", "fields": {…}}}
 *
 * Messages are the Bangla-first sentences the web screens use, so both clients say the same
 * thing about the same failure.
 */
class ApiExceptionRenderer
{
    /** Map a thrown exception to the API's answer, or null to let Laravel handle it. */
    public static function render(Throwable $e, Request $request)
    {
        if (! self::isApiRequest($request)) {
            return null;
        }

        // Validation: the field map is the whole point — the app shows it under each input.
        if ($e instanceof ValidationException) {
            return ApiResponse::fail(
                'validation_failed',
                'কিছু তথ্য ঠিক নেই — নিচের ঘরগুলো দেখুন। / Some fields need attention.',
                422,
                self::fieldErrors($e),
            );
        }

        if ($e instanceof AuthenticationException) {
            return ApiResponse::fail(
                'unauthenticated',
                'আগে লগইন করুন। / Please sign in first.',
                401,
            );
        }

        if ($e instanceof AuthorizationException) {
            return ApiResponse::fail(
                'forbidden',
                'এই কাজটি আপনার জন্য নয়। / You are not allowed to do that.',
                403,
            );
        }

        if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
            return ApiResponse::fail(
                'not_found',
                'যা খুঁজছেন তা পাওয়া যায়নি। / That could not be found.',
                404,
            );
        }

        if ($e instanceof ThrottleRequestsException) {
            $retry = $e->getHeaders()['Retry-After'] ?? null;

            return ApiResponse::fail(
                'rate_limited',
                'খুব দ্রুত চেষ্টা হচ্ছে — একটু পরে আবার। / Too many attempts — try again shortly.',
                429,
                [],
                $retry === null ? [] : ['retry_after' => (int) $retry],
            );
        }

        if ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();

            return ApiResponse::fail(
                self::codeFor($status),
                $status === 404
                    ? 'যা খুঁজছেন তা পাওয়া যায়নি। / That could not be found.'
                    : 'অনুরোধটি সম্পন্ন করা যায়নি। / That request could not be completed.',
                $status,
            );
        }

        // Anything else is a bug. Its message is for the log, not for the phone.
        report($e);

        return ApiResponse::fail(
            'server_error',
            'সার্ভারে সমস্যা হয়েছে — একটু পরে আবার চেষ্টা করুন। / Something went wrong on the server.',
            500,
        );
    }

    public static function isApiRequest(Request $request): bool
    {
        return $request->is('api/*') || $request->is('api');
    }

    /** @return array<string, string> */
    private static function fieldErrors(ValidationException $e): array
    {
        $messages = $e->validator->errors()->messages();

        return array_map(fn (array $lines) => (string) ($lines[0] ?? ''), $messages);
    }

    private static function codeFor(int $status): string
    {
        return match (true) {
            $status === 401 => 'unauthenticated',
            $status === 403 => 'forbidden',
            $status === 404 => 'not_found',
            $status === 405 => 'method_not_allowed',
            $status === 419 => 'session_expired',
            $status === 429 => 'rate_limited',
            $status >= 500 => 'server_error',
            default => 'request_failed',
        };
    }
}
