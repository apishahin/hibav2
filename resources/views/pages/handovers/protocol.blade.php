<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Handover Protocol · {{ $handover->listing?->title ?? 'Hiba' }}</title>
    <link rel="stylesheet" href="/fonts/inter.css"/>
    <link rel="stylesheet" href="/fonts/hind.css"/>
    <link rel="stylesheet" href="/fonts/symbols.css"/>
    <style>
        @page { size: A4; margin: 16mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 12px;
            font-family: Inter, "Hind Siliguri", ui-sans-serif, system-ui, sans-serif;
            color: #111c2d; background: #f0f3ff;
        }
        .sheet {
            width: min(210mm, 100%);
            margin: 0 auto; background: #fff; border-radius: 14px;
            padding: 14mm; box-shadow: 0 12px 40px rgba(15,23,42,.16);
        }
        .hint {
            width: min(210mm, 100%); margin: 0 auto 14px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; font-size: 13px; color: #3e4945;
        }
        .hint button {
            font: inherit; font-weight: 600; background: #005846; color: #fff;
            border: 0; padding: 10px 18px; border-radius: 10px; cursor: pointer;
        }
        .kicker { font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: #005846; font-weight: 700; }
        h1 { font-size: 26px; margin: 6px 0 2px; letter-spacing: -.01em; }
        .sub { font-size: 13px; color: #3e4945; }
        .meta {
            margin: 16px 0 22px; display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; font-size: 12px;
        }
        .meta div { background: #f0f3ff; border-radius: 10px; padding: 10px 12px; }
        .meta b { display: block; font-size: 13px; }
        .meta span { color: #3e4945; }
        ol { margin: 0; padding: 0; list-style: none; counter-reset: step; }
        li {
            counter-increment: step; position: relative;
            padding: 0 0 16px 34px; border-left: 2px solid #bec9c3; margin-left: 12px;
        }
        li:last-child { border-left-color: transparent; padding-bottom: 0; }
        li::before {
            content: counter(step);
            position: absolute; left: -13px; top: 0;
            width: 24px; height: 24px; border-radius: 999px;
            background: #005846; color: #fff; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        li h2 { font-size: 14px; margin: 0 0 3px; }
        li p { font-size: 12.5px; line-height: 1.6; margin: 0; color: #3e4945; }
        li em { display: block; font-size: 11.5px; color: #005846; font-style: normal; margin-top: 3px; }
        .shield { margin-top: 24px; border-top: 1px solid #bec9c3; padding-top: 12px; font-size: 11.5px; color: #3e4945; }
        .shield b { color: #111c2d; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; border-radius: 0; width: auto; padding: 0; }
            .hint { display: none; }
        }
    </style>
</head>
<body>

<div class="hint">
    <span>Print or save as PDF — one page, the protocol for this specific handover.</span>
    <button type="button" onclick="window.print()">Print / Save as PDF</button>
</div>

<div class="sheet">
    <span class="kicker">Hiba • হীবা — Handover Protocol</span>
    <h1>{{ $handover->listing?->title ?? 'Listing removed' }}</h1>
    <p class="sub">প্রটোকল গাইড • {{ $handover->safeHub?->name_bn ?? 'Community hub' }} {{ $handover->micro_spot_decal }}</p>

    <div class="meta">
        <div><b>{{ $handover->donor?->name ?? '—' }}</b><span>Donor (দাতা)</span></div>
        <div><b>{{ $handover->recipient?->name ?? '—' }}</b><span>Recipient (গ্রহীতা)</span></div>
        <div><b>{{ $handover->mediator?->name ?? 'Not assigned' }}</b><span>Mediator (সেতুবন্ধনকারী)</span></div>
        <div><b>{{ optional($handover->scheduled_at)->format('D, j M Y g:i A') ?? '—' }}</b><span>Scheduled slot</span></div>
    </div>

    <ol>
        @foreach($stages as $stage)
            <li>
                <h2>{{ $stage['title'] }}</h2>
                <p>{{ $stage['copy'] }}</p>
                <em>{{ $stage['bn'] }}</em>
            </li>
        @endforeach
    </ol>

    <div class="shield">
        <b>The Hiba Dignity Shield.</b> No phone numbers are exchanged — all messages stay inside
        temporary proxy channels. No cash, tips or surcharges of any kind. A neutral ward steward is
        present at every public hub handover. Please inspect the item together before confirming.
    </div>
</div>

</body>
</html>
