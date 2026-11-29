<?php
declare(strict_types=1);

$root = dirname(__DIR__);

// Compact card inserted by patch-relaydesk-related.php
$compact = <<<'HTML'
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="relaydesk.html">RelayDesk</a><span class="mega__badge">Free</span><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Free encrypted remote screen sharing</span><span class="mega__meta"><a href="relaydesk-pricing.html">Pricing</a><a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">Open App</a></span></div>

HTML;

// Full mega-style card that was accidentally injected into related bands by nav patch
$fullBlock = <<<'HTML'
            <div class="mega__card">
              <span class="mega__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/><circle cx="8" cy="10" r="1.5"/><circle cx="16" cy="10" r="1.5"/><path d="M10 10h4"/></svg>
              </span>
              <div class="mega__body">
                <div class="mega__title-row">
                  <a class="mega__title" href="relaydesk.html">RelayDesk</a>
                  <span class="mega__badge">Free</span>
                  <span class="mega__arrow" aria-hidden="true">&rarr;</span>
                </div>
                <span class="mega__desc">Encrypted remote screen sharing with a room code</span>
                <span class="mega__meta"><a href="relaydesk-pricing.html">Pricing</a><a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">Open App</a></span>
              </div>
            </div>
HTML;

$preferredRelated = <<<'HTML'
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="relaydesk.html">RelayDesk</a><span class="mega__badge">Free</span><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Free encrypted remote screen sharing</span><span class="mega__meta"><a href="relaydesk-pricing.html">Pricing</a><a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">Open App</a></span></div>
HTML;

foreach (glob($root . '/*.html') as $f) {
    $base = basename($f);
    $html = file_get_contents($f);
    if ($html === false || !str_contains($html, 'related-products-heading')) {
        continue;
    }

    $pos = strpos($html, 'related-products-heading');
    $before = substr($html, 0, $pos);
    $after = substr($html, $pos);

    // Strip both styles of RelayDesk cards from the related-band region only
    $after = str_replace($compact, '', $after);
    $after = str_replace($fullBlock . "\n", '', $after);
    $after = str_replace($fullBlock, '', $after);

    // Re-insert one preferred compact card before accent, except on RelayDesk pages
    if ($base !== 'relaydesk.html' && $base !== 'relaydesk-pricing.html') {
        $accent = '            <div class="mega__card mega__card--accent"><div class="mega__title-row"><a class="mega__title" href="products.html">All Products</a>';
        $accentPos = strpos($after, $accent);
        if ($accentPos !== false && !str_contains(substr($after, 0, $accentPos + 200), 'href="relaydesk.html">RelayDesk</a>')) {
            $after = substr($after, 0, $accentPos) . $preferredRelated . "\n" . substr($after, $accentPos);
        }
    }

    $next = $before . $after;
    if ($next !== $html) {
        file_put_contents($f, $next);
        echo "Fixed related: $base\n";
    }
}
