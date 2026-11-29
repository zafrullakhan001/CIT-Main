<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$card = <<<'HTML'
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="relaydesk.html">RelayDesk</a><span class="mega__badge">Free</span><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Free encrypted remote screen sharing</span><span class="mega__meta"><a href="relaydesk-pricing.html">Pricing</a><a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">Open App</a></span></div>
HTML;
$accent = '            <div class="mega__card mega__card--accent"><div class="mega__title-row"><a class="mega__title" href="products.html">All Products</a>';

foreach (glob($root . '/*.html') as $f) {
    $html = file_get_contents($f);
    if ($html === false || !str_contains($html, 'related-products-heading')) {
        continue;
    }
    // Skip if related band already has RelayDesk Free badge card
    if (str_contains($html, 'href="relaydesk.html">RelayDesk</a><span class="mega__badge">Free</span>')) {
        continue;
    }
    $pos = strpos($html, 'related-products-heading');
    if ($pos === false) {
        continue;
    }
    $accentPos = strpos($html, $accent, $pos);
    if ($accentPos === false) {
        continue;
    }
    $html = substr($html, 0, $accentPos) . $card . "\n" . substr($html, $accentPos);
    file_put_contents($f, $html);
    echo 'Related band: ' . basename($f) . PHP_EOL;
}
