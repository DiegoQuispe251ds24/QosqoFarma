@props([
    'size' => 'md',      // sm | md | lg
    'theme' => 'dark',   // dark (texto oscuro) | light (texto blanco)
    'subtitle' => false,
])

@php
    $dim = match ($size) {
        'sm' => 30,
        'lg' => 48,
        default => 38,
    };
    $uid = uniqid('qf_');
@endphp

<span class="qf-logo qf-logo--{{ $size }} qf-logo--{{ $theme }}">
    <svg width="{{ $dim }}" height="{{ $dim }}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $uid }}" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#0172ad"/>
                <stop offset="100%" stop-color="#197a63"/>
            </linearGradient>
        </defs>
        <rect width="48" height="48" rx="12" fill="url(#{{ $uid }})"/>
        <path d="M20 8h8v4h4v4h4v8h-4v4h-4v4h-8v-4h-4v-4h-4v-8h4v-4h4V8z"
              stroke="#ffffff" stroke-opacity="0.3" stroke-width="1.5"/>
        <path d="M21 14h6v7h7v6h-7v7h-6v-7h-7v-6h7v-7z" fill="#ffffff"/>
        <circle cx="24" cy="24" r="2.2" fill="#0172ad"/>
    </svg>

    <span class="qf-logo__text">
        <span class="qf-logo__name">Qosqo<strong>Farma</strong></span>
        @if ($subtitle)
            <span class="qf-logo__sub">Gestión Farmacéutica · IPRESS</span>
        @endif
    </span>
</span>