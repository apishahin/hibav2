<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\User;
use App\Support\AuthPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * v2 screen 47 — লগইন ও প্রমাণীকরণ সেটিংস.
 *
 * The screen writes `auth.*` settings through AuthPolicy's key map, so what a
 * steward saves here is exactly what LoginController and RegisterController
 * enforce. "Last changed" lines are read from admin_settings.updated_at — if a
 * value was never saved they say "default", they do not invent an actor.
 */
class SecuritySettingsController extends Controller
{
    public function edit(): View
    {
        $policy = AuthPolicy::all();

        $lastChanged = [];
        foreach (['otp', 'admin', 'attempts', 'password'] as $group) {
            $lastChanged[$group] = $this->lastChangeFor($group);
        }

        return view('pages.admin.settings-security', [
            'policy' => $policy,
            'twoFactorTransportReady' => AuthPolicy::twoFactorTransportReady(),
            'lastChanged' => $lastChanged,
            'otpSettings' => [

            ],
            // Real steward/mediator rows — the 2FA switch applies to these accounts.
            'privilegedCount' => User::whereIn('role', ['admin', 'super_admin', 'steward'])
                ->orWhere('is_active_mediator', true)
                ->count(),
            // Honest login history: the audit trail of real logout/session rows we hold.
            'recentSessions' => DB::table('sessions')
                ->whereNotNull('user_id')
                ->orderByDesc('last_activity')
                ->take(8)
                ->get(['user_id', 'ip_address', 'last_activity']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'otp_length' => ['required', 'integer', 'min:4', 'max:8'],
            'otp_ttl' => ['required', 'integer', 'min:1', 'max:30'],
            'otp_max_resend' => ['required', 'integer', 'min:1', 'max:10'],
            'session_lifetime' => ['required', 'integer', 'min:15', 'max:1440'],
            'idle_timeout' => ['required', 'integer', 'min:0', 'max:240'],
            'max_login_attempts' => ['required', 'integer', 'min:3', 'max:20'],
            'lockout_minutes' => ['required', 'integer', 'min:1', 'max:120'],
            'password_min' => ['required', 'integer', 'min:4', 'max:32'],
        ], [
            'password_min.min' => 'The minimum password length cannot go below 4 characters.',
            'session_lifetime.min' => 'A session shorter than 15 minutes would log stewards out mid-handover.',
        ]);

        foreach ($data as $key => $value) {
            // The OTP length/ttl are shared with the SMS gateway screen; keep both
            // keys in step so screen 47 and the SMS tab can never disagree.
            if (in_array($key, ['otp_length', 'otp_ttl'], true)) {
                AdminSetting::put('sms.'.$key, (int) $value);
            }

            AdminSetting::put('auth.'.$key, (int) $value);
        }

        // Mandatory 2FA cannot be switched on while no code can be delivered —
        // see AuthPolicy::twoFactorTransportReady(). Refusing here is what stops
        // a steward from locking every privileged account out of the portal.
        $wants2fa = $request->boolean('require_2fa');
        if ($wants2fa && ! AuthPolicy::twoFactorTransportReady()) {
            $wants2fa = false;
            AdminSetting::put('auth.require_2fa', false);

            return back()->withErrors([
                'require_2fa' => 'Mandatory 2FA is unavailable: this build has no OTP transport wired. '
                    .'Enabling it now would lock every admin, steward and mediator out of the portal.',
            ]);
        }

        AdminSetting::put('auth.require_2fa', $wants2fa);

        foreach (['password_require_number', 'password_block_common'] as $flag) {
            AdminSetting::put('auth.'.$flag, $request->boolean($flag));
        }

        return back()->with('status', 'Login & authentication settings saved and recorded in the audit log.');
    }

    /**
     * "Last changed" for one settings group.
     *
     * @return array{by: ?string, at: ?\Illuminate\Support\Carbon}
     */
    private function lastChangeFor(string $group): array
    {
        $prefix = match ($group) {
            'otp' => ['auth.otp_', 'sms.otp_'],
            'admin' => ['auth.require_2fa', 'auth.session_lifetime', 'auth.idle_timeout'],
            'attempts' => ['auth.max_login_attempts', 'auth.lockout_minutes'],
            'password' => ['auth.password_'],
            default => ['auth.'],
        };

        $row = AdminSetting::query()
            ->where(function ($query) use ($prefix) {
                foreach ($prefix as $p) {
                    $query->orWhere('key', 'like', $p.'%');
                }
            })
            ->orderByDesc('updated_at')
            ->first();

        return [
            'by' => $row?->updated_by,
            'at' => $row?->updated_at,
        ];
    }
}
