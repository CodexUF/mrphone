<?php
declare(strict_types=1);

/**
 * Inline SVG icon set. Stroke icons inherit currentColor so they can be
 * tinted with text utilities; no icon font or external request needed.
 */
function icon(string $name, string $class = 'h-5 w-5', float $stroke = 1.6): string
{
    $paths = [
        'phone' => '<rect x="6" y="2.5" width="12" height="19" rx="3"/><path d="M10.5 18.5h3"/>',
        'laptop' => '<rect x="3.5" y="4.5" width="17" height="11" rx="2"/><path d="M2 19.5h20"/>',
        'cpu' => '<rect x="5" y="5" width="14" height="14" rx="2.5"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/>',
        'bag' => '<path d="M5 7.5h14l1 12.5H4L5 7.5z"/><path d="M9 7.5V6a3 3 0 0 1 6 0v1.5"/>',
        'vape' => '<path d="M9.5 3h5a1 1 0 0 1 1 1v8.5a3.5 3.5 0 0 1-3.5 3.5h0A3.5 3.5 0 0 1 8.5 12.5V4a1 1 0 0 1 1-1z"/><path d="M12 16v5"/><path d="M8.5 6.5h7"/>',
        'audio' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="2.5" y="13.5" width="4" height="7" rx="2"/><rect x="17.5" y="13.5" width="4" height="7" rx="2"/>',
        'plug' => '<path d="M9 2.5v5M15 2.5v5"/><path d="M6.5 7.5h11v4a5.5 5.5 0 0 1-11 0v-4z"/><path d="M12 17v4.5"/>',
        'check' => '<path d="m20 6-11 11-5-5"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M8 3v4M16 3v4M3.5 10h17"/>',
        'shield' => '<path d="M12 2.8 19 6v5.5c0 4.6-3 7.7-7 9.7-4-2-7-5.1-7-9.7V6l7-3.2z"/><path d="m9 11.5 2.2 2.2L15.5 10"/>',
        'arrow-right' => '<path d="M4 12h15"/><path d="m13 6 6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
        'menu' => '<path d="M3.5 7h17M3.5 12h17M3.5 17h17"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5.2l3.4 2"/>',
        'pin' => '<path d="M12 21.5s7-6.2 7-11.2a7 7 0 1 0-14 0c0 5 7 11.2 7 11.2z"/><circle cx="12" cy="10" r="2.6"/>',
        'mail' => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 7 9 6.5L21 7"/>',
        'call' => '<path d="M6.2 3.5h3l1.4 4-2 1.4a12 12 0 0 0 6.5 6.5l1.4-2 4 1.4v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4.2 5.7a2 2 0 0 1 2-2.2z"/>',
        'star' => '<path d="m12 3.2 2.6 5.4 5.9.8-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L3.5 9.4l5.9-.8L12 3.2z"/>',
        'chevron-left' => '<path d="m14 6-6 6 6 6"/>',
        'chevron-right' => '<path d="m10 6 6 6-6 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'sparkle' => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/><path d="M18.5 15.5 19.4 18l2.5.9-2.5.9-.9 2.5-.9-2.5-2.5-.9 2.5-.9.9-2.5z"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="0.9" fill="currentColor" stroke="none"/>',
        'facebook' => '<path d="M14.5 8.5h2.5V5.5h-2.6c-2.2 0-3.6 1.5-3.6 3.8v2.2H8v3h2.8V21h3.2v-6.5h2.6l.4-3h-3v-1.7c0-.8.4-1.3 1.5-1.3z"/>',
        'tiktok' => '<path d="M14 3.5c.4 2.4 1.8 3.8 4.2 4v2.9c-1.6.1-3-.4-4.2-1.3v5.7a5.3 5.3 0 1 1-4.6-5.3v3a2.4 2.4 0 1 0 1.7 2.3V3.5H14z"/>',
        'apple' => '<path d="M15.5 3.5c.2 1.8-.6 3.2-1.5 4.1-.9 1-2.2 1.6-3.4 1.5-.1-1.7.7-3.1 1.6-4.1.9-.9 2.3-1.5 3.3-1.5z"/><path d="M18.5 16.8c-.6 1.3-.9 1.9-1.7 3-.9 1.3-2.2 2.9-3.8 2.9-1.4 0-1.8-.9-3.7-.9s-2.3.9-3.7.9c-1.6 0-2.8-1.5-3.7-2.7C-.3 16.1-.6 11.4 1.1 8.8c1-1.6 2.6-2.6 4.3-2.6 1.6 0 2.6 1 4 1 1.3 0 2.1-1 4-1 1.4 0 2.9.8 4 2.1-3.5 1.9-2.9 6.9.7 8.5z"/>',
        'monitor' => '<rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'tablet' => '<rect x="4.5" y="2.5" width="15" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
        'keyboard' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><path d="M6 10h.01M9.5 10h.01M13 10h.01M16.5 10h.01M6 13.5h.01M9.5 13.5h.01M13 13.5h.01M16.5 13.5h.01M8 16.5h8"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-2.7 1.1v.3a2 2 0 1 1-4 0v-.2a1.6 1.6 0 0 0-2.7-1.1l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1A1.6 1.6 0 0 0 3.6 15a2 2 0 1 1 0-4h.2A1.6 1.6 0 0 0 5 8.3l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 2.7-1.1V4a2 2 0 1 1 4 0v.2A1.6 1.6 0 0 0 17.2 5.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0 1.1 2.7h.3a2 2 0 1 1 0 4h-.2a1.6 1.6 0 0 0-1.5 1z"/>',
        'screen' => '<rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4M15.5 12l-2-2-2 2 2 2 2-2z"/>',
        'battery' => '<rect x="2.5" y="7" width="17" height="10" rx="2.5"/><path d="M22 11v2"/><path d="M6 10.5v3M9.5 10.5v3"/>',
        'water' => '<path d="M12 2.5s6 6.3 6 10.5a6 6 0 0 1-12 0c0-4.2 6-10.5 6-10.5z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>',
        'wrench' => '<path d="M14.5 6.5a4.5 4.5 0 0 0 6 6L14 19a3 3 0 1 1-4.2-4.2l6.5-6.5"/><path d="M7.5 3.5 9 7l-3.5 1.5L4 5l3.5-1.5z"/>',
        'whatsapp' => '<path d="M20.5 11.6a8.4 8.4 0 0 1-12.4 7.4L3.5 20.5l1.6-4.6a8.4 8.4 0 1 1 15.4-4.3z"/><path d="M8.8 8.2c.2-.4.4-.4.7-.4h.5c.2 0 .4 0 .6.4l.7 1.6c.1.3 0 .5-.2.7l-.5.6c-.1.2-.2.4 0 .7.4.7 1.1 1.6 2.1 2.1.3.2.5.1.7-.1l.6-.7c.2-.2.4-.3.7-.2l1.6.8c.3.1.4.3.4.5 0 1-.8 1.8-1.7 1.9-.5.1-1.2 0-2.9-.8-2.1-1-3.5-2.8-3.9-3.5-.4-.7-.8-1.5-.8-2.2 0-.7.3-1.3.7-1.7l.4-.5z"/>',
        'truck' => '<path d="M2.5 5.5h11v11h-11z"/><path d="M13.5 9.5h4l3 3.5v3.5h-7z"/><circle cx="6.5" cy="18.5" r="1.8"/><circle cx="17" cy="18.5" r="1.8"/>',
        'tag' => '<path d="M3.5 11.5v-7a1 1 0 0 1 1-1h7l9 9-8 8-9-9z"/><circle cx="8" cy="8" r="1.4"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16.5 4.8a3.5 3.5 0 0 1 0 6.4M17.5 14.4c2.5.5 4 2.5 4 5.6"/>',
        'building' => '<path d="M4 21V4.5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1V21"/><path d="M15 9.5h4a1 1 0 0 1 1 1V21M2.5 21h19"/><path d="M7.5 7.5h1M11 7.5h1M7.5 11h1M11 11h1M7.5 14.5h1M11 14.5h1"/>',
        'heart' => '<path d="M12 20.5s-8-4.9-8-10.4A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.1c0 5.5-8 10.4-8 10.4z"/>',
        'quote' => '<path d="M9 6.5H5.5A2.5 2.5 0 0 0 3 9v3.5h5V9"/><path d="M21 6.5h-3.5A2.5 2.5 0 0 0 15 9v3.5h5V9"/><path d="M3 12.5v2c0 2 1.5 3.5 3.5 3.5H9M15 12.5v2c0 2 1.5 3.5 3.5 3.5H21"/>',
        'recycle' => '<path d="m7.5 8.5-3 5.2M12 4.2l3.4 5.8M17 13.8h6M9.5 20.5h4.4l1.7-3"/><path d="m4.5 13.7 3 5.2 1.8-3.1M9.6 3.4 12 7.5l3-4.1M18.6 17.9l3-5.2h-3.5"/>',
    ];

    $filled = in_array($name, ['star', 'facebook', 'tiktok'], true);
    $body = $paths[$name] ?? $paths['sparkle'];

    return sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="%s" fill="%s" stroke="%s" stroke-width="%s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        e($class),
        $filled ? 'currentColor' : 'none',
        $filled ? 'none' : 'currentColor',
        $filled ? '0' : (string) $stroke,
        $body
    );
}
