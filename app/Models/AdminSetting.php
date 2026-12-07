<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Key/value platform settings. Values are JSON-encoded so callers can store
 * booleans, token maps or arrays behind the same accessor.
 */
class AdminSetting extends Model
{
    protected $fillable = ['key', 'value', 'updated_by'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    /**
     * ধাপ M — one query per request, not one per lookup.
     *
     * The middleware stack asks four settings on every request (maintenance, session lifetime,
     * idle timeout, 2FA) and the layout asks two more (locale, branding). That was eight
     * single-row queries on every page; a page that also renders the profile or the request
     * limit asked more. The whole table is small (a few dozen rows), so it is loaded once and
     * kept for the rest of the request.
     *
     * Nothing is cached across requests here — `put()` writes straight through and drops the
     * memo, so a steward's save is visible on the very next page load. (A cross-request cache
     * would be the next step, and `remembered()` already exists for values that never change.)
     */
    private static ?array $memo = null;

    /** Every setting as key => decoded value, loaded once. */
    public static function all_(): array
    {
        if (self::$memo === null) {
            self::$memo = static::query()->get()->mapWithKeys(
                fn (self $row) => [$row->key => $row->value]
            )->all();
        }

        return self::$memo;
    }

    /** Forget the per-request memo — after a write, or between tests. */
    public static function forgetMemo(): void
    {
        self::$memo = null;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, self::all_()) ? self::all_()[$key] : $default;
    }

    public static function put(string $key, mixed $value, ?string $by = null): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_by' => $by ?? auth()->user()?->name],
        );

        // The layout reads theme tokens on every request — drop both memos.
        self::forgetMemo();
        cache()->forget('admin.setting.'.$key);
    }

    public static function remembered(string $key, mixed $default = null): mixed
    {
        return cache()->rememberForever('admin.setting.'.$key, fn () => static::get($key, $default));
    }
}
