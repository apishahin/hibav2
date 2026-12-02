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
                        @foreach(['local' => 'Local disk', 's3' => 'S3-compatible', 'cdn' => 'CDN'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('driver', $storage['driver']) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Max upload (MB)</span>
                    <input name="max_upload_mb" type="number" min="1" max="200" value="{{ old('max_upload_mb', $storage['max_upload_mb']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">PHP limit: {{ ini_get('upload_max_filesize') }}</span>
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
                    @foreach(['thumbnail' => ['thumbnail (200×200)', 'thumb'], 'card' => ['card (640×480)', 'card'], 'hero' => ['hero (1440×600)', 'hero']] as $key => [$label, $field])
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</span>
                            <input name="{{ $field }}" type="number" min="40" max="100"
                                   value="{{ old($field, $storage['presets'][$key]['quality'] ?? 80) }}"
                                   class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                        </label>
                    @endforeach
                </div>
                <p class="mt-space-sm rounded-lg bg-surface-container-low px-space-md py-space-sm font-label-sm text-label-sm text-on-surface-variant">
                    <strong>Not applied yet:</strong> this build has no image-processing driver installed
                    (no GD/Imagick conversion step), so presets are stored as policy only. Uploads keep their
                    original size until a converter is wired.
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
