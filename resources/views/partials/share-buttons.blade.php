{{-- Plain share links (no third-party scripts). Expects $shareUrl and $shareText. --}}
@php
    $u = urlencode($shareUrl);
    $t = urlencode($shareText);
    $links = [
        ['WhatsApp', 'fab fa-whatsapp', '#25d366', "https://wa.me/?text={$t}%20{$u}"],
        ['Telegram', 'fab fa-telegram-plane', '#229ed9', "https://t.me/share/url?url={$u}&text={$t}"],
        ['Facebook', 'fab fa-facebook-f', '#1877f2', "https://www.facebook.com/sharer/sharer.php?u={$u}"],
        ['X', 'fab fa-x-twitter', '#0f172a', "https://x.com/intent/post?url={$u}&text={$t}"],
    ];
@endphp
<div class="share-buttons d-flex flex-wrap gap-2" data-share-url="{{ $shareUrl }}" data-share-text="{{ $shareText }}">
    <button type="button" class="share-btn" data-share-native hidden aria-label="Share" style="--share: var(--souq-primary)"><i class="fas fa-share-alt"></i></button>
    @foreach($links as [$label, $icon, $color, $href])
        <a href="{{ $href }}" class="share-btn" target="_blank" rel="noopener noreferrer" aria-label="Share on {{ $label }}" title="Share on {{ $label }}" style="--share: {{ $color }}"><i class="{{ $icon }}"></i></a>
    @endforeach
    <button type="button" class="share-btn" data-share-copy aria-label="Copy link" title="Copy link" style="--share: #64748b"><i class="fas fa-link"></i></button>
</div>
