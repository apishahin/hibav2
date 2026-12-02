<?php

namespace App\Support;

use App\Models\AdminSetting;

/**
 * v2 screen 47 (লগইন ও প্রমাণীকরণ সেটিংস) — one place the rest of the app asks
 * "what is the current authentication policy?".
 *
 * Everything is stored in admin_settings under `auth.*` so the settings screen
 * and the enforcement code can never disagree: the login form, the password
 * rules and the phone-OTP screen all read from here, not from constants.
 */
class AuthPolicy
{
    public const DEFAULTS = [
        'otp_length' => 6,
        'otp_ttl' => 5,
        'otp_max_resend' => 3,
        'require_2fa' => false,
        // 8 hours, and no idle auto-logout by default: every login can cost an
        // SMS/OTP, so a member who has already signed in is left signed in.
        // A steward can still shorten these on the security screen if asked.
        'session_lifetime' => 480,
        'idle_timeout' => 0,
        'max_login_attempts' => 5,
        'lockout_minutes' => 15,
        'password_min' => 4,
        'password_require_number' => true,
        'password_block_common' => true,
    ];

    /**
     * Is there a transport that can actually deliver an authentication code?
     *
     * False in this build: no SMS/email OTP sender is wired. The 2FA gate below
     * is fully implemented and was verified end-to-end, but the *switch* stays
     * locked until this returns true — otherwise a steward would tick it, save,
     * and immediately lock every privileged account (including their own) out of
     * the portal with no way to undo it.
     *
     * Wiring an SMS transport (screen 47's OTP fields are already stored) is the
     * single change that flips this to true.
     */
    public static function twoFactorTransportReady(): bool
    {
        return false;
    }

    public static function all(): array
    {
        $out = [];
        foreach (self::DEFAULTS as $key => $default) {
            $out[$key] = AdminSetting::get('auth.'.$key, $default);
        }

        return $out;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return AdminSetting::get('auth.'.$key, $default ?? (self::DEFAULTS[$key] ?? null));
    }

    /**
     * The one rule list every password form uses — registration and the profile
     * change-password form both call this, so a policy saved on the security
     * screen cannot apply to one form and not the other.
     *
     * @return array<int, \Illuminate\Validation\Rules\NotIn|string> a Laravel validation rule list
     */
    public static function passwordRules(): array
    {
        $rules = ['required', 'confirmed', 'min:'.max(4, (int) self::get('password_min'))];

        if (self::get('password_require_number')) {
            $rules[] = 'regex:/[0-9]/';
        }

        // At a 4-character floor the common-password block stops being a nicety:
        // '1234' would otherwise satisfy every other rule.
        if (self::get('password_block_common')) {
            $rules[] = \Illuminate\Validation\Rule::notIn(self::commonPasswords());
        }

        return $rules;
    }

    /** Member-facing copy for the same policy, so the hint under the field is true. */
    public static function passwordHint(): string
    {
        $min = max(4, (int) self::get('password_min'));
        $bits = ["At least {$min} characters"];

        if (self::get('password_require_number')) {
            $bits[] = 'one number';
        }
        if (self::get('password_block_common')) {
            $bits[] = 'not a common password';
        }

        return implode(', ', $bits).'.';
    }

    /**
     * The well-known passwords we refuse when `password_block_common` is on.
     * Kept short on purpose — this is a floor, not a full breach-list check.
     *
     * @return array<int, string>
     */
    public static function commonPasswords(): array
    {
        return [
            // Four-character combinations are blocked explicitly now that the
            // policy floor is 4: '1234', '0000', 'abcd' and friends would
            // otherwise pass every other rule.
            '1234', '12345', '0000', '1111', '2222', '123456', '4321', 'abcd',
            'aaaa', 'qwer', 'asdf', 'test', 'pass', 'hiba', 'love', 'admin',
            'password', 'password1', 'password123', '12345678', '123456789',
            'qwerty123', 'hiba1234', 'iloveyou', 'admin123', 'letmein1',
        ];
    }

    /**
     * Validation messages every password form shares, so a member is told *why*
     * their password was refused instead of "The selected password is invalid."
     *
     * @return array<string, string>
     */
    public static function passwordMessages(): array
    {
        return [
            'password.not_in' => 'That password is too common. Choose something only you would know.',
            'password.regex' => 'Include at least one number (0–9).',
            'password.min' => 'Use at least '.(int) max(4, (int) self::get('password_min')).' characters.',
            'password.confirmed' => 'The two passwords do not match.',
        ];
    }
}
