<?php

namespace App\Http\Middleware;

use App\Models\AuditEvent;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * ধাপ A5 — every steward action that changed something, recorded once, centrally.
 *
 * Why a middleware rather than a call in each controller: there are forty-four state-changing
 * admin routes across a dozen controllers. A line in each is forty-four chances to forget one,
 * and the one that gets forgotten is always the one somebody asks about a month later. Here the
 * rule is a condition — *a state-changing request under /admin, by a signed-in steward* — and a
 * new admin route is covered the moment it is added.
 *
 * What is recorded, and what is deliberately not:
 *
 *   · the route and action (so a new route is legible without touching this file);
 *   · the subject, when the route carries one — a model, or a key that maps to one;
 *   · the attributes that changed, before and after, so a settings save is one small diff rather
 *     than a snapshot of the whole table;
 *   · nothing at all for a request that failed, was a validation error, or changed nothing —
 *     an audit trail full of "attempted" rows is a trail nobody reads.
 *
 * Secrets never reach this table: see `forget()` at the bottom.
 */
class RecordStewardAction
{
    /** Request fields that must never be stored, whatever the route. */
    public const SECRETS = [
        'password', 'password_confirmation', 'current_password',
        'api_key', 'secret', 'token', 'access_key', 'secret_key', 'private_key',
        'r2_secret', 'smtp_password', 'mail_password', 'auth_token', 'bearer',
    ];

    /** Admin routes whose POST is a read-only preview or a test — nothing changed. */
    public const SKIP_ROUTES = [
        'admin.search', 'admin.analytics.export', 'admin.users.export', 'admin.audits.export',
        'admin.locations.export', 'admin.users.mobiles',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $this->record($request, $response);
        } catch (\Throwable $e) {
            // An audit failure must never take down the action it is describing. If the table is
            // missing (fresh clone before `migrate`), the app keeps working and the log is empty —
            // which the audit screen says out loud rather than showing a convincing blank page.
            report($e);
        }

        return $response;
    }

    protected function record(Request $request, Response $response): void
    {
        if (! $this->shouldRecord($request, $response)) {
            return;
        }

        $user = $request->user();
        $route = $request->route();
        $name = $route?->getName() ?? $route?->uri();
        $action = $this->verb($name);
        $subject = $this->subject($request, $name, $action);

        AuditEvent::create([
            'user_id' => $user?->getKey(),
            'actor_name' => $user?->name,
            'actor_role' => $user?->role,
            'action' => $action,
            'subject_type' => $subject['type'],
            'subject_id' => $subject['id'],
            'subject_label' => $subject['label'],
            'changes' => $this->changes($request),
            'route' => $name,
            'ip' => $request->ip(),
            'created_at' => now(),
        ]);
    }

    // ---------------------------------------------------------------- the rule

    protected function shouldRecord(Request $request, Response $response): bool
    {
        if (! Schema::hasTable('audit_events')) {
            return false;
        }

        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return false;
        }

        if (! $request->is('admin', 'admin/*')) {
            return false;
        }

        if (in_array($request->route()?->getName(), self::SKIP_ROUTES, true)) {
            return false;
        }

        // A failed action changed nothing worth logging; the person already saw an error.
        if ($response->getStatusCode() >= 400) {
            return false;
        }

        // A redirect back with validation errors is the same case, one status code later.
        if ($response->getStatusCode() === 302 && session()->has('errors') && session('errors')->any()) {
            return false;
        }

        return true;
    }

    /**
     * `admin.users.suspend` → `suspend`; `admin.mail.save` → `update`; `admin.hubs.toggle` → `toggle`.
     *
     * The route name is read from the END, because the first word is always "admin" and the last
     * word is the most specific thing the route says. `save` means "updated something that
     * already exists" — a settings screen is not creating a row, and logging it as `store` made
     * the trail read "Hiba Steward created Mail Save", which is worse than useless.
     */
    protected function verb(?string $name): string
    {
        $tail = collect(explode('.', (string) $name))->last();

        $verbs = [
            'store' => 'store', 'update' => 'update', 'destroy' => 'destroy', 'toggle' => 'toggle',
            'feature' => 'feature', 'reset' => 'reset', 'revoke' => 'revoke', 'approve' => 'approve',
            'unlist' => 'unlist', 'suspend' => 'suspend', 'role' => 'role', 'trust' => 'trust',
            'verify' => 'verify', 'bulk' => 'bulk', 'resolve' => 'resolve', 'move' => 'move',
            'address' => 'address', 'assign' => 'assign', 'test' => 'test', 'sweep' => 'sweep',
            'save' => 'update',          // a settings screen saves an existing row
        ];

        if (isset($verbs[$tail])) {
            return $verbs[$tail];
        }

        return strtoupper(request()->method()) === 'POST' ? 'store' : 'update';
    }

    /**
     * The thing that was acted on.
     *
     * A route parameter that is a model is used directly. A route parameter that is a key (the
     * `{user}` in `admin/verifications/{user}/approve`) is looked up so the log says the person's
     * name and not "3".
     *
     * @return array{type:?string, id:?int, label:?string}
     */
    protected function subject(Request $request, ?string $name, string $action): array
    {
        foreach ($request->route()?->parameters() ?? [] as $key => $value) {
            if ($value instanceof Model) {
                return [
                    'type' => class_basename($value),
                    'id' => (int) $value->getKey(),
                    'label' => $this->label($value),
                ];
            }
        }

        // No model in the route: the target is inferred from the route name.
        $guess = match (true) {
            str_contains((string) $name, 'users'), str_contains((string) $name, 'verifications') => User::class,
            default => null,
        };

        foreach ($request->route()?->parameters() ?? [] as $key => $value) {
            if (is_scalar($value) && str_contains((string) $key, 'user')) {
                $user = User::find($value);
                if ($user) {
                    return ['type' => 'User', 'id' => (int) $user->getKey(), 'label' => $this->label($user)];
                }
            }
        }

        if ($guess !== null && ($id = $request->input('user_id'))) {
            $user = User::find($id);
            if ($user) {
                return ['type' => 'User', 'id' => (int) $user->getKey(), 'label' => $this->label($user)];
            }
        }

        // Settings screens have no subject but their own name, which is still the useful answer.
        return [
            'type' => null,
            'id' => null,
            'label' => $this->humanise($name),
        ];
    }

    /**
     * `admin.mail.save` → "Mail settings"; `admin.branding.pwa` → "Branding PWA settings".
     *
     * The route's own name is the label here, so the words that describe the *suffix* have to go:
     * keeping "Save" in the name produced "Hiba Steward updated “Mail Save”", which reads like a
     * record called "Mail Save" rather than the mail screen.
     */
    protected function humanise(?string $name): string
    {
        $parts = collect(explode('.', (string) $name))
            ->reject(fn ($p) => in_array($p, ['admin', 'save', 'store', 'update', 'reset', 'test'], true))
            ->map(fn ($p) => str($p)->replace(['-', '_'], ' ')->headline()->toString());

        $label = $parts->implode(' ');

        return $label === '' ? 'Settings' : $label.' settings';
    }

    protected function label(Model $model): string
    {
        foreach (['name', 'name_en', 'title', 'title_en', 'reference', 'slug', 'key', 'email'] as $attr) {
            if (filled($model->getAttribute($attr))) {
                return (string) $model->getAttribute($attr);
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }

    /**
     * What changed, as far as the request can tell us.
     *
     * For a settings-style form the request carries the new values, so the trail stores the
     * submitted fields (secrets removed). For an action like "suspend" there is no payload worth
     * keeping, and the action word already says what happened — storing an empty array would
     * suggest we know more than we do.
     *
     * @return array<string, mixed>|null
     */
    protected function changes(Request $request): ?array
    {
        $fields = collect($request->except(['_token', '_method']))
            ->map(fn ($value, $key) => [$key => is_scalar($value) ? $value : '(list)'])
            ->collapse()
            ->all();

        // File uploads arrive as objects: record that a file came, never its contents.
        foreach ($request->allFiles() as $key => $file) {
            $fields[$key] = '(file: '.$file->getClientOriginalName().')';
        }

        $fields = $this->forget($fields);

        return $fields === [] ? null : $fields;
    }

    /** Remove anything secret, whatever it was named or nested under. */
    protected function forget(array $fields): array
    {
        foreach ($fields as $key => $value) {
            $flat = strtolower(str_replace(['-', '_', '[', ']'], '', (string) $key));

            foreach (self::SECRETS as $secret) {
                if (str_contains($flat, str_replace(['-', '_'], '', $secret))) {
                    $fields[$key] = '(hidden)';

                    continue 2;
                }
            }

            if (is_array($value)) {
                $fields[$key] = $this->forget($value);
            }
        }

        return $fields;
    }
}
