<?php

namespace App\Support\Api;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * ধাপ N — one envelope, one error shape, for every `/api/v1` answer.
 *
 * An app cannot guess. Before this the four read-only endpoints each returned a slightly
 * different object (`{count, items}` here, a bare list there, an error as `{error, message}`),
 * and a Flutter client would have needed a special case per screen.
 *
 * What every answer looks like now:
 *
 *   success:  {"data": …, "meta": {...}}            (meta only when there is something to say)
 *   failure:  {"error": {"code": "…", "message": "…", "fields": {...}}}
 *
 * `code` is stable and machine-readable (`validation_failed`, `unauthenticated`, `forbidden`,
 * `not_found`, `rate_limited`, `server_error`), `message` is the Bangla-first sentence a
 * member can read, and `fields` lists per-field validation errors keyed by field name.
 */
class ApiResponse
{
    /** A successful answer. */
    public static function ok(mixed $data, array $meta = [], int $status = 200): JsonResponse
    {
        $body = ['data' => $data];

        if ($meta !== []) {
            $body['meta'] = $meta;
        }

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE);
    }

    /** A successful answer built from a paginator, with the paging facts the app needs. */
    public static function paginated(LengthAwarePaginator $paginator, ?callable $map = null, array $extra = []): JsonResponse
    {
        $items = $map
            ? collect($paginator->items())->map($map)->values()
            : collect($paginator->items())->values();

        return self::ok($items, [
            'page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'pages' => $paginator->lastPage(),
            'has_more' => $paginator->hasMorePages(),
        ] + $extra);
    }

    /** A failure, in the one shape the app parses. */
    public static function fail(string $code, string $message, int $status = 400, array $fields = [], array $extra = []): JsonResponse
    {
        $error = ['code' => $code, 'message' => $message];

        if ($fields !== []) {
            $error['fields'] = $fields;
        }

        return response()->json(['error' => $error] + $extra, $status, [], JSON_UNESCAPED_UNICODE);
    }
}
