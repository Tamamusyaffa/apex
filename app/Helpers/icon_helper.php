<?php

if (! function_exists('icon')) {
    /**
     * Inline SVG icon set (Lucide-inspired, ISC licensed).
     */
    function icon(string $name, string $class = 'h-5 w-5', float $strokeWidth = 1.8): string
    {
        $icons = [
            'menu'            => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'x'               => '<path d="M18 6 6 18M6 6l12 12"/>',
            'arrow-right'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-left'      => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
            'arrow-up-right'  => '<path d="M7 17 17 7M7 7h10v10"/>',
            'arrow-down'      => '<path d="M12 5v14M6 13l6 6 6-6"/>',
            'chevron-down'    => '<path d="m6 9 6 6 6-6"/>',
            'chevron-left'    => '<path d="m15 18-6-6 6-6"/>',
            'chevron-right'   => '<path d="m9 18 6-6-6-6"/>',
            'search'          => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'external-link'   => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
            'mail'            => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 7 9 6 9-6"/>',
            'mail-open'       => '<path d="M3 9.5 12 3l9 6.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="m3 10 9 6 9-6"/>',
            'phone'           => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.6 2Z"/>',
            'phone-call'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.6 2Z"/><path d="M15 2a7 7 0 0 1 7 7M15 6a3 3 0 0 1 3 3"/>',
            'whatsapp'        => '<path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.5L3 20.5l1.4-4.7A8.5 8.5 0 1 1 20.5 11.7Z"/><path d="M8.2 7.7c.2-.4.4-.4.7-.4h.6c.2 0 .4 0 .6.5l.8 1.8c.1.3.1.5-.1.8l-.6.7c-.2.2-.3.4-.1.7.4.8 1 1.4 1.8 1.9.3.2.5.2.7 0l.7-.8c.2-.2.4-.3.7-.2l1.7.8c.3.1.4.3.4.5 0 .8-.5 1.5-1 1.9-.6.4-1.3.5-2.1.4-1.3-.2-2.6-1-3.7-2-1-1-1.6-2.2-1.8-3.3-.2-.9 0-1.7.4-2.3Z"/>',
            'instagram'       => '<rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.6" cy="6.4" r="0.8" fill="currentColor" stroke="none"/>',
            'facebook'        => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/>',
            'youtube'         => '<path d="M21.5 7.1a3 3 0 0 0-2.1-2.1C17.6 4.5 12 4.5 12 4.5s-5.6 0-7.4.5A3 3 0 0 0 2.5 7.1 31 31 0 0 0 2 12a31 31 0 0 0 .5 4.9 3 3 0 0 0 2.1 2.1c1.8.5 7.4.5 7.4.5s5.6 0 7.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 22 12a31 31 0 0 0-.5-4.9Z"/><path d="m10 15.5 5-3.5-5-3.5Z"/>',
            'tiktok'          => '<path d="M15 3v12.2a4.8 4.8 0 1 1-4-4.7"/><path d="M15 3c.4 3.2 2.3 5 5.5 5.4"/>',
            'map-pin'         => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
            'map'             => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3Z"/><path d="M9 3v15M15 6v15"/>',
            'compass'         => '<circle cx="12" cy="12" r="9"/><path d="m16.2 7.8-2.5 5.9-5.9 2.5 2.5-5.9Z"/>',
            'calendar'        => '<rect x="3" y="4.5" width="18" height="17" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/>',
            'calendar-days'   => '<rect x="3" y="4.5" width="18" height="17" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>',
            'clock'           => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'users'           => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
            'user'            => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'ticket'          => '<path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 11v2M13 15v2"/>',
            'mountain'        => '<path d="m3 20 6.5-12 4 7 2.5-4L21 20Z"/><path d="m7.5 11.5 2-1 2 2"/>',
            'mountain-snow'   => '<path d="m3 20 6.5-13 4 8 2.5-4L21 20Z"/><path d="m7.3 10.2 2.2 1.1 2.1-1.6 1.9 2.1"/>',
            'tent'            => '<path d="M3 20 12 5l9 15Z"/><path d="M12 5v15M7.5 20l4.5-8 4.5 8"/>',
            'waves'           => '<path d="M2 7c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 12c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 17c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2"/>',
            'footprints'      => '<path d="M4 16.5c0-2 .5-4 1.5-5.8.8-1.5 2.7-1.3 3.2.3.5 1.8.2 4-.5 5.8-.5 1.4-2.2 1.3-3 .2l-1.2-1.5Z"/><path d="M16 7.5c0-2 .5-4 1.5-5.8.8-1.5 2.7-1.3 3.2.3.5 1.8.2 4-.5 5.8-.5 1.4-2.2 1.3-3 .2Z"/><path d="M5 19h3M18 10h3"/>',
            'sun'             => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon'            => '<path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/>',
            'leaf'            => '<path d="M20 4C12 4 5 8 5 15c0 3 2 5 5 5 7 0 10-7 10-16Z"/><path d="M4 21c2-6 6-9 11-11"/>',
            'flame'           => '<path d="M12 22c4 0 7-3 7-7 0-3-2-5-3.5-7C14 5.5 13 3 13 2c-.5 3-2 4.5-3.5 6C8 9.5 7 11 7 13c0 2 1 3 2 4-.2-1.5.2-3 1.5-4 1.2 2 1.5 3.5 1.5 4.5C12 20 10 20 10 22Z"/>',
            'backpack'        => '<path d="M6 8a6 6 0 0 1 12 0v12H6Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2M6 13h12M9 13v3h6v-3M2 12a4 4 0 0 1 4-4M22 12a4 4 0 0 0-4-4"/>',
            'shield-check'    => '<path d="m12 22 8-4V5l-8-3-8 3v13Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
            'sparkles'        => '<path d="m12 3 1.3 4.2L17.5 8.5l-4.2 1.3L12 14l-1.3-4.2-4.2-1.3 4.2-1.3ZM5 16l.8 2.2L8 19l-2.2.8L5 22l-.8-2.2L2 19l2.2-.8ZM19 14l.7 1.8 1.8.7-1.8.7L19 19l-.7-1.8-1.8-.7 1.8-.7Z"/>',
            'star'            => '<path d="m12 2 3 6.3 7 .9-5 4.8 1.2 6.9L12 17.6 5.8 21l1.2-6.9-5-4.8 7-.9Z"/>',
            'check'           => '<path d="m4 12.5 5 5L20 6.5"/>',
            'check-circle'    => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.7 2.8L16.5 9"/>',
            'plus'            => '<path d="M12 5v14M5 12h14"/>',
            'info'            => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
            'alert-circle'    => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>',
            'route'           => '<circle cx="6" cy="19" r="3"/><circle cx="18" cy="5" r="3"/><path d="M9 19h5a4 4 0 0 0 0-8H9a4 4 0 0 1 0-8h3"/>',
            'send'            => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
            'message-circle'  => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6A8.4 8.4 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8Z"/>',
            'layout-dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
            'newspaper'       => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0V6"/><path d="M10 6h8M10 10h8M10 14h8M10 18h5"/>',
            'file-text'       => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>',
            'briefcase'       => '<rect x="2.5" y="7" width="19" height="13" rx="2.5"/><path d="M8.5 7V5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v2M2.5 12.5a19 19 0 0 0 19 0M12 12v2"/>',
            'settings'        => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H2.8v-4H3a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.6v-.2h4V3a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4H21a1.7 1.7 0 0 0-1.6 1Z"/>',
            'log-out'         => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'edit'            => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>',
            'trash'           => '<path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/>',
            'eye'             => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'upload'          => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v13"/>',
            'image'           => '<rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
            'globe'           => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/>',
            'lock'            => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
            'heart'           => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>',
            'quote'           => '<path d="M3 11h5v7H3ZM16 11h5v7h-5Z"/><path d="M8 11V8a5 5 0 0 1 5-5M21 11V8a5 5 0 0 0-5-5"/>',
            'play'            => '<circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4Z"/>',
            'tag'             => '<path d="M20 13 13 20l-9-9V3h8l8 8Z"/><circle cx="7.5" cy="7.5" r="1"/>',
            'list'            => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
            'copy'            => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
            'download'        => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
            'key'             => '<circle cx="7.5" cy="15.5" r="4.5"/><path d="m11 12 9-9M17 3l3 3M14 6l3 3"/>',
            'shield'          => '<path d="m12 22 8-4V5l-8-3-8 3v13Z"/>',
            'activity'        => '<path d="M3 12h4l3-9 4 18 3-9h4"/>',
            'compass-outline' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5Z"/>',
        ];

        $body = $icons[$name] ?? $icons['compass-outline'];

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="'
            . esc((string) $strokeWidth)
            . '" stroke-linecap="round" stroke-linejoin="round" class="'
            . esc($class)
            . '" aria-hidden="true">' . $body . '</svg>';
    }
}
