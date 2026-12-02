@extends('layouts.admin')

@section('title', 'Storage & media · Hiba')

@section('content')
<div class="w-full max-w-[72rem]">

    <x-admin.page-header
        :trail="['System Settings', 'Storage & media']"
        title="Storage & media"
        bn="স্টোরেজ ও মিডিয়া সেটিংস"
        description="Storage driver, upload limits and image presets. The usage panel reads the real public disk, and the orphan list is derived from what listings actually point at." />

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-space-xl items-start">

        <form method="POST" action="{{ route('admin.storage.save') }}" class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
            @csrf
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Driver &amp; limits</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Driver</span>
                    <select name="driver" class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30">
                        @foreach(['local' => 'Local disk', 'r2' => 'Cloudflare R2', 's3' => 'S3-compatible', 'cdn' => 'CDN'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('driver', $storage['driver']) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Max upload (MB)</span>
                    <input name="max_upload_mb" type="number" min="1" max="200" value="{{ old('max_upload_mb', $storage['max_upload_mb']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                    @if($phpLimit['mb'] !== null)
                        <span class="font-label-sm text-label-sm {{ (int) $storage['max_upload_mb'] > $phpLimit['mb'] ? 'text-error font-semibold' : 'text-on-surface-variant' }}">
                            PHP allows at most {{ $phpLimit['mb'] }} MB
                            ({{ str_replace('_', ' ', (string) $phpLimit['key']) }} = {{ ini_get($phpLimit['key']) }})
                            @if($phpLimit['mb'] < 1) — raise it in php.ini and restart Apache @endif
                        </span>
                    @endif
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Allowed types</span>
                    <input name="types" value="{{ old('types', $storage['types']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <div>
                <p class="font-label-md text-label-md text-on-surface font-semibold mb-2">Image presets — quality %</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                    @foreach(['thumbnail' => ['thumb (400 px)', 'thumb'], 'card' => ['card (1280 px)', 'card'], 'hero' => ['hero (1600 px)', 'hero']] as $key => [$label, $field])
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</span>
                            <input name="{{ $field }}" type="number" min="40" max="100"
                                   value="{{ old($field, $storage['presets'][$key]['quality'] ?? 80) }}"
                                   class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                        </label>
                    @endforeach
                </div>
                <p class="mt-space-sm rounded-lg px-space-md py-space-sm font-label-sm text-label-sm {{ $compressor['available'] ? 'bg-primary-fixed/50 text-on-primary-fixed' : 'bg-error-container/60 text-on-error-container' }}">
                    @if($compressor['available'])
                        <strong>Applied on every upload:</strong> the quality values above are the starting point, and
                        <span class="font-mono">ImageCompressor</span> lowers them further when a file exceeds its byte budget.
                        See the measured before/after list in the Photo compression panel below.
                    @else
                        <strong>Not applied right now:</strong> this PHP build has no GD extension, so uploads are
                        stored at their original size. Install <span class="font-mono">php-gd</span> (with WebP support)
                        and restart the web server to switch compression on.
                    @endif
                </p>
            </div>

            <button class="h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">Save settings</button>
        </form>

        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Storage usage</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">Public disk, measured now.</p>

            <p class="font-headline-md text-headline-md text-on-surface font-bold">{{ number_format($usage['bytes'] / 1048576, 2) }} MB</p>
            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ number_format($usage['files']) }} file(s) on the public disk</p>

            <div class="mt-space-md flex flex-col gap-1">
                @foreach(['public' => 'storage/app/public', 'private' => 'storage/app/private', 'logs' => 'storage/logs'] as $key => $path)
                    <div class="flex items-center justify-between font-label-sm text-label-sm">
                        <span class="text-on-surface-variant font-mono text-[11px]">{{ $path }}</span>
                        <span class="text-on-surface">{{ number_format($usage['physical'][$key] / 1048576, 2) }} MB</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-space-md">
                <p class="font-label-md text-label-md text-on-surface font-semibold mb-space-sm">Largest files</p>
                @forelse($usage['largest'] as $file)
                    <div class="flex items-center justify-between gap-2 py-1 border-t border-outline-variant/40 first:border-t-0">
                        <span class="font-mono text-[11px] text-on-surface-variant truncate">{{ $file['path'] }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface shrink-0">{{ number_format($file['bytes'] / 1024, 0) }} KB</span>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Nothing on the public disk yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Compression: what actually saves the storage --}}
    <section class="mt-space-xl rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-space-sm">
            <div class="min-w-0">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Photo compression</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Every listing photo is down-scaled to the size it is displayed at, metadata is stripped
                    (EXIF can carry GPS), and the result is re-encoded as WebP — never at the cost of quality: when
                    a file already fits its budget the spare room is spent back on quality, not on a smaller file.
                    Quality only steps down for dense photos (night shots, foliage), and it stops at 60%.
                </p>
            </div>
            <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-sm text-label-sm
                         {{ $compressor['available'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
                <span class="material-symbols-outlined text-[16px]">{{ $compressor['available'] ? 'check_circle' : 'error' }}</span>
                {{ $compressor['available'] ? ($compressor['webp'] ? 'GD + WebP ready' : 'GD ready (JPEG only)') : 'GD missing — originals stored' }}
            </span>
        </div>

        <div class="mt-space-md grid grid-cols-1 sm:grid-cols-3 gap-space-md">
            @foreach(['hero' => 'Hero / detail page', 'card' => 'Card & listing grid', 'thumb' => 'Thumbnail'] as $key => $label)
                @php $p = $compressor['presets'][$key]; @endphp
                <div class="rounded-xl bg-surface-container-low p-space-sm">
                    <p class="font-label-md text-label-md text-on-surface font-semibold">{{ $label }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">
                        longest edge {{ $p['max_edge'] }} px · starts at quality {{ $p['quality'] }} · budget {{ $p['budget_kb'] }} KB
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-space-md">
            <div class="flex flex-wrap items-baseline justify-between gap-space-sm mb-space-sm">
                <p class="font-label-md text-label-md text-on-surface font-semibold">Last uploads — measured, not promised</p>
                @if($compressStats['count'] > 0)
                    <p class="font-label-sm text-label-sm text-on-surface-variant">
                        {{ $compressStats['count'] }} upload{{ $compressStats['count'] === 1 ? '' : 's' }} ·
                        {{ $compressStats['before'] }} → {{ $compressStats['after'] }} in total
                        @if($compressStats['saved_pct'] > 0)
                            <span class="ml-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed">−{{ $compressStats['saved_pct'] }}%</span>
                        @endif
                    </p>
                @endif
            </div>
            @forelse($compressor['log'] as $entry)
                <div class="flex items-center justify-between gap-2 py-1.5 border-t border-outline-variant/40 first:border-t-0">
                    <div class="min-w-0">
                        <p class="font-label-sm text-label-sm text-on-surface truncate">{{ $entry['name'] ?? 'upload' }}</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">
                            {{ round(($entry['before'] ?? 0) / 1024) }} KB → {{ round(($entry['after'] ?? 0) / 1024) }} KB
                            @if(!empty($entry['w'])) · {{ $entry['w'] }}×{{ $entry['h'] }} px @endif
                            · {{ $entry['disk'] ?? '—' }} · {{ $entry['at'] ?? '' }}
                        </p>
                        @if(empty($entry['compressed']))
                            <p class="font-label-sm text-label-sm text-on-surface-variant/80">
                                Stored as uploaded — nothing to compress (already optimised or not a decodable image).
                            </p>
                        @endif
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ ($entry['saved_pct'] ?? 0) > 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
                        {{ ($entry['saved_pct'] ?? 0) > 0 ? '−'.$entry['saved_pct'].'%' : 'no saving' }}
                    </span>
                </div>
            @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    No uploads yet. The first listing photo with an image will show its before/after size here.
                </p>
            @endforelse
        </div>
    </section>

    {{-- Cloudflare R2 --}}
    <section class="mt-space-xl rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-space-sm">
            <div class="min-w-0">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Cloudflare R2</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    R2 is S3-compatible — no egress fee, which matters for a photo-heavy public site.
                    Choose “Cloudflare R2” as the driver above and fill this in once.
                    Active disk right now: <span class="font-mono">{{ $activeDisk }}</span>.
                </p>
            </div>
            <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-sm text-label-sm
                         {{ $r2Configured ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
                <span class="material-symbols-outlined text-[16px]">{{ $r2Configured ? 'cloud_done' : 'cloud_off' }}</span>
                {{ $r2Configured ? 'Configured' : 'Not configured' }}
            </span>
        </div>

        @unless($r2AdapterInstalled)
            <p class="mt-space-md rounded-lg bg-secondary-fixed/60 px-space-md py-space-sm font-label-md text-label-md text-on-secondary-fixed">
                The S3 adapter package is not installed yet. Run
                <span class="font-mono">composer require league/flysystem-aws-s3-v3 "^3.0"</span> then reload this page.
                Until then R2 cannot be used and uploads stay on the local public disk.
            </p>
        @endunless

        <form method="POST" action="{{ route('admin.storage.save') }}" class="mt-space-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-md">
            @csrf
            <input type="hidden" name="driver" value="{{ $storage['driver'] }}"/>
            <input type="hidden" name="max_upload_mb" value="{{ $storage['max_upload_mb'] }}"/>
            <input type="hidden" name="types" value="{{ $storage['types'] }}"/>
            <input type="hidden" name="thumb" value="{{ $storage['presets']['thumbnail']['quality'] ?? 75 }}"/>
            <input type="hidden" name="card" value="{{ $storage['presets']['card']['quality'] ?? 82 }}"/>
            <input type="hidden" name="hero" value="{{ $storage['presets']['hero']['quality'] ?? 88 }}"/>

            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Bucket name</span>
                <input name="r2_bucket" value="{{ old('r2_bucket', $r2['bucket']) }}" placeholder="hiba-media"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Region</span>
                <input name="r2_region" value="{{ old('r2_region', $r2['region'] ?: 'auto') }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                <span class="font-label-sm text-label-sm text-on-surface-variant">R2 has no regions — keep “auto”.</span>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Access key ID</span>
                <input name="r2_access_key" value="{{ old('r2_access_key', $r2['access_key']) }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Endpoint</span>
                <input name="r2_endpoint" value="{{ old('r2_endpoint', $r2['endpoint']) }}"
                       placeholder="https://<account_id>.r2.cloudflarestorage.com"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Secret access key</span>
                <input name="r2_secret" type="password" autocomplete="new-password"
                       placeholder="{{ $r2['has_secret'] ? '•••••••• stored — leave blank to keep it' : 'Not set yet' }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Public bucket URL</span>
                <input name="r2_public_url" value="{{ old('r2_public_url', $r2['public_url']) }}"
                       placeholder="https://media.hiba.org"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Connect a custom domain to the bucket in Cloudflare, or use the r2.dev URL for testing.</span>
            </label>
            <label class="flex items-start gap-2 rounded-lg bg-surface-container-low p-space-sm cursor-pointer self-end">
                <input type="checkbox" name="r2_path_style" value="1" @checked(old('r2_path_style', $r2['path_style']))
                       class="mt-0.5 w-4 h-4 rounded accent-primary"/>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Path-style endpoint (R2 needs this on)</span>
            </label>

            <div class="sm:col-span-2 lg:col-span-3 flex flex-col sm:flex-row gap-2">
                <button class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">Save storage &amp; R2 settings</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.storage.r2-test') }}" class="mt-2">
            @csrf
            <button class="h-10 px-space-md rounded-lg bg-surface-container text-tertiary font-label-lg text-label-lg inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">cable</span> Test R2 connection (write → read → delete)
            </button>
        </form>
    </section>

    {{-- Orphan sweep --}}
    <section class="mt-space-xl rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-space-sm">
            <div class="min-w-0">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Maintenance &amp; cleanup</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Files on the public disk that no listing points at. {{ number_format($orphanCount) }} orphan(s),
                    {{ number_format($referencedCount) }} referenced path(s) from listings.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.storage.sweep') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                @csrf
                <label class="inline-flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                    <input type="checkbox" name="dry_run" value="1" checked class="w-4 h-4 rounded accent-primary"/>
                    Dry run — count only, delete nothing
                </label>
                <button class="h-10 px-space-md rounded-lg bg-surface-container text-tertiary font-label-lg text-label-lg">Run sweep</button>
            </form>
        </div>

        @if($orphanCount === 0)
            <p class="mt-space-md font-body-sm text-body-sm text-on-surface-variant">
                No orphans found — every file on the public disk is referenced by a listing.
            </p>
        @else
            <div class="mt-space-md overflow-x-auto">
                <table class="w-full min-w-[30rem] text-left">
                    <thead>
                        <tr class="bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                            <th class="px-space-md py-space-sm">Path</th>
                            <th class="px-space-md py-space-sm text-right">Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orphans as $orphan)
                            <tr class="border-t border-outline-variant/40">
                                <td class="px-space-md py-space-sm font-mono text-[12px] text-on-surface-variant">{{ $orphan['path'] }}</td>
                                <td class="px-space-md py-space-sm text-right font-label-sm text-label-sm">{{ number_format($orphan['bytes'] / 1024, 0) }} KB</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
