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

    public static function get(string $key, mixed $default = null): mixed
    {
        $row = static::query()->where('key', $key)->first();

        return $row?->value ?? $default;
    }

    public static function put(string $key, mixed $value, ?string $by = null): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_by' => $by ?? auth()->user()?->name],
        );

        // The layout reads theme tokens on every request — drop the memo.
        cache()->forget('admin.setting.'.$key);
    }

    public static function remembered(string $key, mixed $default = null): mixed
    {
        return cache()->rememberForever('admin.setting.'.$key, fn () => static::get($key, $default));
    }
}
