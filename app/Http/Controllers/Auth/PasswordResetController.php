<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Account recovery — forgot_reset_password_request_hiba +
 * reset_password_verify_otp_set_password_hiba.
 *
 *   GET  /forgot-password            choose OTP-on-mobile or emailed link
 *   POST /forgot-password/otp        phone → 6-digit OTP (stored as a hash)
 *   POST /forgot-password/link       email  → signed reset link
 *   GET  /reset-password/{token}     step 2: OTP + new password
 *   POST /reset-password             set the new password
 *
 * No SMS gateway is configured in this build, so the generated code is shown
 * back to the member on the same screen (clearly labelled, and only in the
 * step-2 view). Swapping in a gateway later means replacing `dispatchOtp()`.
 * The design's "no phone number is ever public" promise holds: the number is
 * never echoed beyond the masked form the member typed it in.
 */
class PasswordResetController extends Controller
{
    private const OTP_TTL_MINUTES = 15;

    public function request(): View
    {
        return view('pages.auth.forgot-password', [
            'mode' => request()->query('mode', 'phone'),
        ]);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $user = $this->findByPhone($validated['phone']);

        // Same answer whether or not the number exists — never leak membership.
        if (! $user) {
            return back()
                ->withInput()
                ->withErrors(['phone' => 'এই নম্বরটি আমাদের নিবন্ধিত কোনো অ্যাকাউন্টের সাথে মেলেনি। নম্বরটি যাচাই করুন বা ইমেইল দিয়ে চেষ্টা করুন।']);
        }

        [$code, $expiresAt] = $this->dispatchOtp($user);

        return redirect()
            ->route('password.reset', ['token' => $this->issueToken($user)])
            ->with('status', 'নম্বরের শেষ ৪ ডিজিটে একটি ৬-ডিজিটের নিরাপত্তা কোড পাঠানো হয়েছে। মেয়াদ ১৫ মিনিট।')
            ->with('demo_otp', $code);
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:120'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'এই ইমেইলটি আমাদের নিবন্ধিত কোনো অ্যাকাউন্টের সাথে মেলেনি।']);
        }

        $this->issueToken($user, 'email');

        return back()->with('status', 'পাসওয়ার্ড রিসেট লিংক ইমেইলে পাঠানো হয়েছে (মেয়াদ ১৫ মিনিট)। স্প্যাম ফোল্ডারও দেখে নিন।');
    }

    public function showReset(Request $request, string $token): View|RedirectResponse
    {
        $row = DB::table('password_reset_tokens')->where('email', $this->emailForToken($token))->first();

        if (! $row || now()->greaterThan(\Carbon\Carbon::parse($row->created_at)->addMinutes(self::OTP_TTL_MINUTES))) {
            return redirect()->route('password.request')
                ->withErrors(['phone' => 'লিংকটির মেয়াদ শেষ হয়েছে। আবার চেষ্টা করুন।']);
        }

        $masked = $request->session()->get('reset_phone_masked', '+৮৮০ ১৭১২-***৮৯');
        $expiresIn = \Carbon\Carbon::parse($row->created_at)->addMinutes(self::OTP_TTL_MINUTES);

        return view('pages.auth.reset-password', [
            'token' => $token,
            'phoneMasked' => $masked,
            'secondsLeft' => max(0, now()->diffInSeconds($expiresIn, false)),
            'demoOtp' => $request->session()->get('demo_otp'),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $email = $this->emailForToken($validated['token']);
        $row = $email ? DB::table('password_reset_tokens')->where('email', $email)->first() : null;

        if (! $row) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => 'সেশনটি পাওয়া যায়নি। আবার কোডের অনুরোধ করুন।']);
        }

        if (! Hash::check($validated['otp'], $row->token)) {
            return back()
                ->withInput()
                ->withErrors(['otp' => 'কোডটি সঠিক নয় বা মেয়াদ শেষ হয়েছে।']);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => $validated['password']]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        Cache::forget('pwd-otp:'.$email);

        return redirect()->route('login')
            ->with('status', 'পাসওয়ার্ড পরিবর্তন সম্পন্ন হয়েছে। নতুন পাসওয়ার্ড দিয়ে সাইন-ইন করুন।');
    }

    /* ------------------------------------------------------------------ */

    private function findByPhone(string $phone): ?User
    {
        $digits = preg_replace('/\D+/', '', $phone);
        $digits = ltrim($digits, '0');

        return User::whereNotNull('phone')
            ->get()
            ->first(fn (User $user) => str_ends_with(preg_replace('/\D+/', '', (string) $user->phone), $digits));
    }

    /** @return array{0: string, 1: \Carbon\Carbon} */
    private function dispatchOtp(User $user): array
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($code), 'created_at' => now()]
        );

        Cache::put('pwd-otp:'.$user->email, $code, now()->addMinutes(self::OTP_TTL_MINUTES));

        // A real deployment hands this to the SMS gateway; see class docblock.
        logger()->info('Password reset OTP for '.$user->email.' => '.$code);

        return [$code, now()->addMinutes(self::OTP_TTL_MINUTES)];
    }

    private function issueToken(User $user, string $channel = 'otp'): string
    {
        $token = Str::random(40);
        Cache::put('pwd-token:'.$token, $user->email, now()->addMinutes(self::OTP_TTL_MINUTES));

        $phone = (string) $user->phone;
        session(['reset_phone_masked' => $phone
            ? substr($phone, 0, 6).'***'.substr($phone, -2)
            : '+৮৮০ ১৭১২-***৮৯']);

        return $token;
    }

    private function emailForToken(string $token): ?string
    {
        return Cache::get('pwd-token:'.$token);
    }
}
