<?php

namespace App\Models;

use App\Support\Permissions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * ধাপ A8 — one role and the areas it may open.
 *
 * The four roles the app shipped with are seeded here as `is_builtin`, and their permission lists
 * are the honest description of what they could already do before this screen existed — no role
 * gained or lost a single screen in this step.
 */
class Role extends Model
{
    protected $fillable = ['name', 'label_bn', 'label_en', 'description', 'permissions', 'is_builtin', 'token'];

    protected function casts(): array
    {
        return ['permissions' => 'array', 'is_builtin' => 'boolean'];
    }

    /** The roles the panel cannot delete, because the app itself depends on the names. */
    public const BUILTIN = [
        'super_admin' => ['সুপার অ্যাডমিন', 'Super admin', 'সব কিছু, সবসময় — এটি একটি তালিকা নয়, মালিকানা।'],
        'admin' => ['অ্যাডমিন', 'Admin', 'স্টুয়ার্ড প্যানেলের সব ঘর (রোল পর্দা ছাড়া)।'],
        'steward' => ['স্টুয়ার্ড', 'Steward', 'মডারেশন, সদস্য আর কনটেন্ট — সেটিংস নয়।'],
        'mediator' => ['মিডিয়েটর', 'Mediator', 'শুধু মধ্যস্থতার ডেস্ক ও যাচাই।'],
    ];

    /** The permission list each built-in role starts with (a super admin can change the middle two). */
    public static function builtinPermissions(string $name): array
    {
        return match ($name) {
            'super_admin' => array_keys(Permissions::AREAS),
            'admin' => array_values(array_diff(array_keys(Permissions::AREAS), ['roles'])),
            'steward' => ['dashboard', 'moderation', 'listings', 'abuse', 'verifications', 'campaigns', 'stories', 'users', 'audits'],
            'mediator' => ['dashboard', 'verifications'],
            default => [],
        };
    }

    public function newToken(): string
    {
        return $this->forceFill(['token' => Str::random(48)])->save() ? $this->token : '';
    }

    /** Areas it may open, cleaned to names that still exist. */
    public function areas(): array
    {
        return array_values(array_intersect((array) $this->permissions, array_keys(Permissions::AREAS)));
    }
}
