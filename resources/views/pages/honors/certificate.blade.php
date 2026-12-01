<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Certificate of Civic Honor · {{ $honors->displayName($nameFormat) }}</title>
    <link rel="stylesheet" href="/fonts/inter.css"/>
    <link rel="stylesheet" href="/fonts/hind.css"/>
    <link rel="stylesheet" href="/fonts/symbols.css"/>
    <style>
        /* Print-first: A4 keepsake, no app chrome. Save as PDF from the browser. */
        @page { size: A4; margin: 14mm; }

        :root {
            --ink: #111c2d;
            --muted: #3e4945;
            --primary: #005846;
            --secondary: #904d00;
            --jute: #fbf8f1;
            --rule: #bec9c3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 12px;
            background: #f0f3ff;
            font-family: Inter, "Hind Siliguri", ui-sans-serif, system-ui, sans-serif;
            color: var(--ink);
        }

        .sheet {
            /* A4 on paper, but never wider than the screen it is previewed on */
            width: min(210mm, 100%);
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            border-radius: 15px;
            padding: 16mm;
            box-shadow: 0 12px 40px rgba(15, 23, 42, .18);
            position: relative;
            overflow: hidden;
        }

        .panel {
            background: var(--jute);
            border-radius: 12px;
            padding: 14mm 12mm;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .panel::before,
        .panel::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            filter: blur(28px);
        }
        .panel::before { width: 160px; height: 160px; background: #ffdcc3; top: -60px; right: -60px; }
        .panel::after  { width: 140px; height: 140px; background: #9df3d7; bottom: -50px; left: -50px; }

        .row { display: flex; align-items: center; justify-content: space-between; }

        .eyebrow {
            font-size: 11px;
            letter-spacing: .12em;
            text-transform: uppercase;
            font-weight: 600;
            color: var(--secondary);
        }

        .ref {
            font-size: 11px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            background: #d8e3fb;
            color: var(--muted);
            padding: 3px 8px;
            border-radius: 999px;
        }

        .roundel {
            width: 62px; height: 62px;
            margin: 18px auto 12px;
            border-radius: 999px;
            background: rgba(254, 147, 44, .9);
            color: #663500;
            display: flex; align-items: center; justify-content: center;
        }

        .roundel .material-symbols-outlined { font-size: 30px; }

        .org {
            font-size: 11px;
            letter-spacing: .18em;
            text-transform: uppercase;
            font-weight: 600;
            color: var(--primary);
        }

        h1 {
            font-size: 30px;
            line-height: 1.2;
            margin: 6px 0 2px;
            letter-spacing: -.01em;
        }

        .bn { font-size: 13px; color: var(--muted); }

        .name-block {
            margin: 22px auto;
            padding: 14px 22px;
            background: rgba(255, 255, 255, .85);
            border-radius: 10px;
            display: inline-block;
            max-width: 100%;
        }

        .name-block .cap {
            font-size: 10px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--muted);
            display: block;
        }

        .name {
            font-size: 26px;
            font-weight: 700;
            color: var(--primary);
            margin: 4px 0 2px;
            letter-spacing: -.01em;
        }

        .jurisdiction { font-size: 12px; font-weight: 600; color: var(--secondary); }

        .citation {
            font-size: 14px;
            line-height: 1.75;
            max-width: 460px;
            margin: 0 auto;
            color: var(--ink);
        }

        .signatures {
            margin-top: auto;
            padding-top: 26px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            text-align: left;
        }

        .sig { font-size: 12px; }
        .sig strong { display: block; font-weight: 600; }
        .sig span { color: var(--muted); font-size: 11px; }

        .seal {
            width: 40px; height: 40px;
            border-radius: 999px;
            background: var(--secondary);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 4px;
        }

        .seal-row { text-align: center; }
        .seal-row b { font-size: 11px; color: var(--secondary); }

        .foot {
            margin-top: 22px;
            border-top: 1px solid var(--rule);
            padding-top: 10px;
            font-size: 10px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        @media (min-width: 640px) {
            body { padding: 24px; }
        }

        .print-hint {
            max-width: 210mm;
            width: 100%;
            margin: 0 auto 14px;
            font-size: 13px;
            color: #3e4945;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
        }

        .print-hint button {
            font: inherit;
            font-weight: 600;
            background: var(--primary);
            color: #fff;
            border: 0;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; border-radius: 0; width: auto; min-height: auto; padding: 0; }
            .print-hint { display: none; }
        }
    </style>
</head>
<body>

<div class="print-hint">
    <span>Use your browser's Print dialog and choose “Save as PDF” for the high-resolution keepsake.</span>
    <button type="button" onclick="window.print()">Print / Save as PDF</button>
</div>

<div class="sheet">
    <div class="panel">

        <div class="row">
            <span class="eyebrow">Dhaka Civic Charter</span>
            <span class="ref">{{ $claim?->reference ?? \App\Models\CivicClaim::nextReference() }}</span>
        </div>

        <div class="roundel">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">nature_people</span>
        </div>

        <span class="org">Hiba Civic Mutual Aid • হীবা নাগরিক সংহতি</span>
        <h1>Certificate of Civic Honor</h1>
        <span class="bn">বিশেষ নাগরিক সংহতি ও নিঃস্বার্থ উপহার সম্মাননা</span>

        <div class="name-block">
            <span class="cap">Conferred With Esteem Upon</span>
            <p class="name">{{ $honors->displayName($nameFormat) }}</p>
            <span class="jurisdiction">{{ $honors->jurisdiction() }}</span>
        </div>

        <p class="citation">“{{ $honors->citation() }}”</p>

        <div class="signatures">
            <div class="sig">
                <strong>Dr. A. Chowdhury</strong>
                <span>Registrar, Dhaka Civic Charter</span>
            </div>
            <div class="seal-row">
                <div class="seal">
                    <span class="material-symbols-outlined" style="font-size:18px;">verified</span>
                </div>
                <b>EST. {{ now()->format('Y') }}</b>
            </div>
            <div class="sig" style="text-align:right;">
                <strong>Tanvir Hasan</strong>
                <span>{{ $honors->jurisdiction() }} Hub</span>
            </div>
        </div>

        <div class="foot">
            <span>100% Biodegradable Jute Paper • Local Dhaka Weave</span>
            <span>A4 Framed Keepsake</span>
        </div>
    </div>
</div>

</body>
</html>
