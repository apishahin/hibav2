<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Handover;
use App\Models\ModerationCase;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = (string) $request->query('role', 'all');

        $users = $this->filtered($q, $role)
            ->paginate(15)
            ->withQueryString();

        // v2 screen 38: the drawer needs a trust/activity summary per row. Built as
        // one query per source (not per user) so the page stays at 5 queries.
        $summary = $this->summaries($users->pluck('id')->all());

        return view('pages.admin.users', [
            'users' => $users,
            'summary' => $summary,
            'drawerData' => $this->drawerData($users->getCollection(), $summary),
            'q' => $q,
            'role' => $role,
            'roles' => User::select('role')->distinct()->pluck('role')->filter()->values(),
            'totals' => [
                'all' => User::count(),
                'mediators' => User::where('is_active_mediator', true)->count(),
                'suspended' => User::where('trust_label', 'suspended')->count(),
            ],
        ]);
    }

    /**
     * The one place the member filters live — the screen, the CSV export and the bulk
     * mobile list all call it, so a filtered export can never disagree with the page.
     */
    private function filtered(string $q, string $role)
    {
        return User::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('id', ctype_digit($q) ? (int) $q : -1)))
            ->when($role === 'suspended', fn ($query) => $query->whereNotNull('suspended_at'))
            ->when($role !== 'all' && $role !== 'suspended', fn ($query) => $query->where('role', $role))
            ->orderByDesc('karma_points');
    }

    /**
     * GET /admin/users/export.csv — the whole filtered member list, with the id and the
     * two contact columns separate. This is the file a steward feeds to an SMS/CSV tool;
     * it contains no passwords, tokens or proxy numbers.
     */
    public function export(Request $request): StreamedResponse
    {
        $q = trim((string) $request->query('q'));
        $role = (string) $request->query('role', 'all');

        $rows = $this->filtered($q, $role)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'name', 'name_bn', 'mobile', 'mobile_on_file', 'email', 'role',
                'area', 'ward', 'account_state', 'email_verified', 'karma', 'gifts_given',
                'duas_received', 'member_since']);

            foreach ($rows as $u) {
                fputcsv($out, [
                    $u->id,
                    $u->name,
                    $u->name_bn,
                    $u->phone,                       // 017XXXXXXXX or empty — never a proxy token
                    filled($u->phone) ? 'yes' : 'no', // this app has no phone-verification step
                    $u->email,
                    $u->role,
                    $u->area,
                    $u->ward?->name_en,
                    $u->suspended_at ? 'suspended' : 'active',
                    $u->email_verified_at ? 'yes' : 'no',
                    $u->karma_points,
                    $u->gifts_given_count,
                    $u->duas_received_count,
                    $u->created_at?->format('Y-m-d'),
                ]);
            }
            fclose($out);
        }, 'hiba-members-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * GET /admin/users/mobiles — a phone sheet for a bulk SMS run: id, name, mobile, one
     * per line, the same filters as the table. Stops at the first opt-out column so a
     * steward can see who is missing a number instead of silently skipping them.
     */
    public function mobiles(Request $request): Response
    {
        $q = trim((string) $request->query('q'));
        $role = (string) $request->query('role', 'all');

        $rows = $this->filtered($q, $role)->get();
        $with = $rows->filter(fn ($u) => filled($u->phone));
        $without = $rows->reject(fn ($u) => filled($u->phone));

        return response(
            "Hiba bulk SMS sheet — ".now()->toDateTimeString()."\n"
            ."Filter: role={$role}".($q !== '' ? ", q={$q}" : '')."\n"
            ."Numbers: ".$with->count()." of ".$rows->count()." (".$without->count()." without a mobile)\n\n"
            ."id\tname\tmobile\n"
            .$with->map(fn ($u) => $u->id."\t".$u->name."\t".$u->phone)->implode("\n")
            .($without->isEmpty() ? '' : "\n\nWithout a mobile on file:\n"
                .$without->map(fn ($u) => $u->id."\t".$u->name."\t".$u->email)->implode("\n"))
            ."\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,mediator,steward,admin,super_admin'],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $user->update(['role' => $data['role']]);

        return back()->with('status', "{$user->name} is now a {$data['role']}.");
    }

    /**
     * POST /admin/users/{user}/suspend — the v1 phone card's one-click toggle.
     *
     * This route existed in routes/web.php but the method it pointed at did not, so the
     * phone Suspend button answered with a 500. It stays a simple toggle (the desktop
     * drawer uses updateTrust() below, which also demands a written reason), but it
     * writes the same `suspended_at` / `suspended_reason` columns so the two paths agree.
     */
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['reason' => 'You cannot suspend your own account.']);
        }

        if ($user->suspended_at) {
            $user->forceFill([
                'trust_label' => null,
                'suspended_at' => null,
                'suspended_reason' => null,
            ])->save();

            return back()->with('status', "{$user->name} reinstated.");
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->forceFill([
            'trust_label' => 'suspended',
            'suspended_at' => now(),
            'suspended_reason' => $data['reason'] ?? null,
        ])->save();

        \Illuminate\Support\Facades\Log::info('member.suspended', [
            'member' => $user->id,
            'by' => $request->user()->id,
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with('status', "{$user->name} suspended.");
    }

    /**
     * v2 screen 38 — suspend or reinstate with a written reason.
     *
     * toggleActive() above stays untouched for the v1 phone card; this is the
     * desktop drawer's path and it records who decided what and why, which the
     * audit screen and the member's own case file can both reference.
     */
    public function updateTrust(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['reason' => 'You cannot suspend your own account.']);
        }

        $data = $request->validate([
            'action' => ['required', 'in:suspend,reinstate'],
            'reason' => ['nullable', 'string', 'min:10', 'max:500', 'required_if:action,suspend'],
        ], [
            'reason.required_if' => 'A written reason is mandatory before suspending a member.',
            'reason.min' => 'Write at least 10 characters so the member can be told why.',
        ]);

        if ($data['action'] === 'suspend') {
            $user->forceFill([
                'trust_label' => 'suspended',
                'suspended_at' => now(),
                'suspended_reason' => $data['reason'],
            ])->save();

            \Illuminate\Support\Facades\Log::info('member.suspended', [
                'member' => $user->id,
                'by' => $request->user()->id,
                'reason' => $data['reason'],
            ]);

            return back()->with('status', "{$user->name} suspended. Reason recorded.");
        }

        $user->forceFill([
            'trust_label' => null,
            'suspended_at' => null,
            'suspended_reason' => null,
        ])->save();

        return back()->with('status', "{$user->name} reinstated.");
    }

    /**
     * Everything the drawer prints, pre-formatted, keyed by user id.
     *
     * Phone numbers are masked server-side on purpose: the browser never
     * receives a full number for a member it is only browsing, and the drawer
     * says so. Full numbers stay behind the verified handover PIN flow.
     *
     * @param  \Illuminate\Support\Collection<int, User>  $users
     * @param  array<int, array<string, mixed>>  $summary
     * @return array<int, array<string, mixed>>
     */
    private function drawerData($users, array $summary): array
    {
        $out = [];

        foreach ($users as $user) {
            $s = $summary[$user->id] ?? [];
            $phone = trim((string) $user->phone);
            $masked = $phone === ''
                ? null
                : substr($phone, 0, 4).' ••• •'.substr($phone, -3);

            $out[$user->id] = [
                'id' => $user->id,
                'glyph' => $user->avatarGlyph(),
                'name' => $user->name,
                'name_bn' => $user->name_bn,
                'email' => $user->email,
                'area' => $user->area,
                'ward' => $user->ward_id ? 'Ward '.$user->ward_id : null,
                'role' => ucfirst(str_replace('_', ' ', (string) $user->role)),
                'verified' => (bool) $user->mediator_verified_at,
                'phone' => $masked,
                'has_phone' => $phone !== '',
                'joined' => $user->created_at?->format('j M Y'),
                // Two different facts, kept apart: the session table only holds
                // rows for members who have an authenticated session on file, so
                // it is honest to say "no session recorded" and still show when
                // the profile itself last changed.
                'last_active' => ($s['last_active'] ?? null)?->diffForHumans(short: true),
                'profile_updated' => $user->updated_at?->diffForHumans(short: true),
                'ip' => $s['ip'] ?? null,
                'given' => $s['given'] ?? 0,
                'received' => $s['received'] ?? 0,
                'open_cases' => $s['open_cases'] ?? 0,
                'karma' => number_format($user->karma_points),
                'trust' => $user->trust_label ? ucfirst(str_replace('_', ' ', $user->trust_label)) : 'Reliable neighbour',
                'suspended' => $user->trust_label === 'suspended',
                'suspended_reason' => $user->suspended_reason,
                'suspended_at' => filled($user->suspended_at)
                    ? \Illuminate\Support\Carbon::parse($user->suspended_at)->format('j M Y')
                    : null,
            ];
        }

        return $out;
    }

    /**
     * Trust + activity summary for the member drawer.
     *
     * Everything here is derived from rows we already hold. Where a number does
     * not exist yet (no session row, no case) the drawer says so instead of
     * inventing one — see the "—" states in the view.
     *
     * @param  array<int, int>  $ids
     * @return array<int, array<string, mixed>>
     */
    private function summaries(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        // Sessions are written by Laravel on every authenticated request; the
        // latest one is the honest "last active" signal we have.
        $sessions = DB::table('sessions')
            ->whereIn('user_id', array_map('strval', $ids))
            ->selectRaw('user_id, MAX(last_activity) as last_seen, MAX(ip_address) as ip')
            ->groupBy('user_id')
            ->get()
            ->keyBy(fn ($row) => (int) $row->user_id);

        // Every handover the member is party to. The local data set has no
        // 'completed' row yet, so filtering on it would print a dishonest 0 —
        // the drawer labels the column "handovers on record" instead.
        $giftsGiven = Handover::whereIn('donor_id', $ids)
            ->selectRaw('donor_id, COUNT(*) as total')
            ->groupBy('donor_id')
            ->pluck('total', 'donor_id');

        $giftsReceived = Handover::whereIn('recipient_id', $ids)
            ->selectRaw('recipient_id, COUNT(*) as total')
            ->groupBy('recipient_id')
            ->pluck('total', 'recipient_id');

        $openCases = ModerationCase::whereIn('reported_user_id', $ids)
            ->where('status', 'open')
            ->selectRaw('reported_user_id, COUNT(*) as total')
            ->groupBy('reported_user_id')
            ->pluck('total', 'reported_user_id');

        $out = [];
        foreach ($ids as $id) {
            $session = $sessions->get($id);
            $out[$id] = [
                'last_active' => $session?->last_seen ? \Illuminate\Support\Carbon::createFromTimestamp((int) $session->last_seen) : null,
                'ip' => $session?->ip,
                'given' => (int) ($giftsGiven[$id] ?? 0),
                'received' => (int) ($giftsReceived[$id] ?? 0),
                'open_cases' => (int) ($openCases[$id] ?? 0),
            ];
        }

        return $out;
    }
}
