@props([
    'size' => 36,          // height of the mark in px
    'wordmark' => true,    // show the "souq" text next to the mark
    'tone' => 'dark',      // dark (on light backgrounds) or light (on dark backgrounds)
    'intro' => false,      // play the entrance animation
    'float' => false,      // gentle idle float (hero use)
    'once' => false,       // play the entrance only on the first page of a visit
])
@php
    $gid = 'souq-grad-' . Str::random(6);
@endphp
<span {{ $attributes->class([
    'souq-logo',
    'souq-logo--light' => $tone === 'light',
    'souq-logo--intro' => $intro,
    'souq-logo--float' => $float,
    'souq-logo--once' => $once,
]) }} style="--logo-size: {{ (int) $size }}px">
    <svg class="souq-logo-mark" viewBox="0 0 64 64" width="{{ (int) $size }}" height="{{ (int) $size }}" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="{{ $gid }}" x1="12" y1="22" x2="52" y2="60" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#2dd4bf"/>
                <stop offset="1" stop-color="#0f766e"/>
            </linearGradient>
        </defs>
        <g class="souq-logo-bag">
            <path class="souq-logo-handle" d="M23 27V18a9 9 0 0 1 18 0v9" fill="none" stroke="#115e59" stroke-width="4.5" stroke-linecap="round"/>
            <path d="M14.6 22h34.8a3 3 0 0 1 3 3.2l-1.9 28.3a6 6 0 0 1-6 5.5H19.5a6 6 0 0 1-6-5.5L11.6 25.2a3 3 0 0 1 3-3.2z" fill="url(#{{ $gid }})"/>
            <path class="souq-logo-arch" d="M25 59V44.5c0-5.2 3-9 7-11.2 4 2.2 7 6 7 11.2V59z" fill="#fff"/>
        </g>
        <path class="souq-logo-leaf" d="M41.5 10.5c2.6-5.6 8.4-7.6 13-6.6-.6 5.4-6.4 9.6-13 6.6z" fill="#f59e0b"/>
    </svg>
    @if($wordmark)
        <span class="souq-logo-word">souq</span>
    @endif
</span>

@once
<style nonce="{{ Vite::cspNonce() }}">
    .souq-logo {
        display: inline-flex;
        align-items: center;
        gap: calc(var(--logo-size) * 0.22);
        line-height: 1;
        vertical-align: middle;
    }
    .souq-logo-mark { flex: none; overflow: visible; }
    .souq-logo-word {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-weight: 800;
        font-size: calc(var(--logo-size) * 0.78);
        letter-spacing: -0.04em;
        color: #0f172a;
        padding-bottom: calc(var(--logo-size) * 0.08);
    }
    .souq-logo--light .souq-logo-word { color: #fff; }

    .souq-logo-bag, .souq-logo-leaf, .souq-logo-arch {
        transform-box: fill-box;
    }
    .souq-logo-bag { transform-origin: 50% 100%; }
    .souq-logo-leaf { transform-origin: 0% 100%; }
    .souq-logo-arch { transform-origin: 50% 100%; }

    /* Hover: the bag hops and the leaf waves */
    a:hover > .souq-logo .souq-logo-bag,
    .souq-logo:hover .souq-logo-bag { animation: souq-hop .6s cubic-bezier(.3, 1.6, .5, 1); }
    a:hover > .souq-logo .souq-logo-leaf,
    .souq-logo:hover .souq-logo-leaf { animation: souq-wave .8s ease-in-out; }

    /* Entrance */
    .souq-first .souq-logo--once .souq-logo-bag,
    .souq-logo--intro .souq-logo-bag { animation: souq-drop .7s cubic-bezier(.3, 1.5, .5, 1) both; }
    .souq-first .souq-logo--once .souq-logo-arch,
    .souq-logo--intro .souq-logo-arch { animation: souq-rise .5s .35s cubic-bezier(.3, 1.4, .5, 1) both; }
    .souq-first .souq-logo--once .souq-logo-leaf,
    .souq-logo--intro .souq-logo-leaf { animation: souq-sprout .5s .55s cubic-bezier(.3, 1.6, .5, 1) both; }
    .souq-first .souq-logo--once .souq-logo-word,
    .souq-logo--intro .souq-logo-word { animation: souq-word .6s .2s ease-out both; }

    /* Idle float */
    .souq-logo--float .souq-logo-mark { animation: souq-float 4s ease-in-out infinite; }
    .souq-logo--float.souq-logo--intro .souq-logo-mark { animation-delay: 1s; }

    @keyframes souq-hop {
        0%, 100% { transform: translateY(0) scale(1, 1); }
        25% { transform: translateY(0) scale(1.08, .9); }
        55% { transform: translateY(-14%) scale(.96, 1.05); }
    }
    @keyframes souq-wave {
        0%, 100% { transform: rotate(0); }
        25% { transform: rotate(-18deg); }
        60% { transform: rotate(10deg); }
    }
    @keyframes souq-drop {
        0% { opacity: 0; transform: translateY(-35%) scale(.7) rotate(-8deg); }
        100% { opacity: 1; transform: none; }
    }
    @keyframes souq-rise {
        0% { transform: scaleY(0); }
        100% { transform: none; }
    }
    @keyframes souq-sprout {
        0% { opacity: 0; transform: scale(0) rotate(-40deg); }
        100% { opacity: 1; transform: none; }
    }
    @keyframes souq-word {
        0% { opacity: 0; transform: translateX(-8px); }
        100% { opacity: 1; transform: none; }
    }
    @keyframes souq-float {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-6px) rotate(-2deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .souq-logo *, .souq-logo { animation: none !important; }
    }
</style>
@endonce
