<?php
/**
 * One-shot uplift for product + pricing HTML pages.
 * Run: php scripts/uplift-product-pages.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$headerSnippet = file_get_contents($root . '/partials/header.snippet.html');
$footerSnippet = file_get_contents($root . '/partials/footer.snippet.html');
$headerSnippet = preg_replace(
    '/<button type="button" class="nav__link">Our Products/',
    '<button type="button" class="nav__link is-active">Our Products',
    $headerSnippet,
    1
);

$orgBlock = <<<'JSON'
      {
        "@type": "Organization",
        "@id": "https://craniumit.com/#organization",
        "name": "Cranium Information Technology",
        "alternateName": "CraniumIT",
        "url": "https://craniumit.com",
        "email": "info@craniumit.com",
        "description": "Edifies Technology — cybersecurity, IT infrastructure, consulting, outsourcing, custom software, and enterprise products.",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "47 Nandidurga Road",
          "addressLocality": "Bangalore",
          "postalCode": "560046",
          "addressCountry": "IN"
        },
        "sameAs": [
          "https://www.facebook.com/icranium",
          "https://www.instagram.com/craniuminformationtechnology/",
          "https://x.com/craniumIT",
          "https://www.linkedin.com/company/cranium-information-technology"
        ]
      }
JSON;

$allProducts = [
    'cmms' => ['href' => 'cmms.html', 'title' => 'OpenCMMS', 'desc' => 'AI-powered CMMS — local, SaaS or Docker', 'pricing' => 'cmms-pricing.html', 'demo' => 'https://opencmms.198-251-72-41.nip.io/login'],
    'linknest' => ['href' => 'linknest.html', 'title' => 'LinkNest', 'desc' => 'Application portal & URL governance', 'pricing' => 'linknest-pricing.html'],
    'mercury' => ['href' => 'mercury.html', 'title' => 'Mercury Mail Server', 'desc' => 'Local SMTP · POP3 · IMAP', 'pricing' => 'mercury-pricing.html'],
    'browser-launcher' => ['href' => 'browser-launcher.html', 'title' => 'Browser Launcher Pro', 'desc' => 'Windows & WSL browser control', 'pricing' => 'browser-launcher-pricing.html'],
    'ssl-forge' => ['href' => 'ssl-forge.html', 'title' => 'SSL Forge', 'desc' => 'Browser-first SSL / PKI toolkit', 'pricing' => null],
    'relaydesk' => ['href' => 'relaydesk.html', 'title' => 'RelayDesk', 'desc' => 'Free encrypted remote screen sharing', 'pricing' => 'relaydesk-pricing.html', 'demo' => 'https://relaydesk.198-251-72-41.nip.io/'],
];

function relatedBandHtml(string $currentKey, array $allProducts): string
{
    $cards = '';
    foreach ($allProducts as $key => $p) {
        if ($key === $currentKey) {
            continue;
        }
        $meta = isset($p['pricing'])
            ? '<span class="mega__meta"><a href="' . htmlspecialchars($p['pricing'], ENT_QUOTES) . '">Pricing</a></span>'
            : '<span class="mega__meta"><a href="contact.html?product=' . htmlspecialchars($key, ENT_QUOTES) . '">Request Demo</a></span>';
        if (!empty($p['demo'])) {
            $meta = '<span class="mega__meta"><a href="' . htmlspecialchars($p['pricing'], ENT_QUOTES) . '">Pricing</a><a href="' . htmlspecialchars($p['demo'], ENT_QUOTES) . '" target="_blank" rel="noopener noreferrer">Live Demo</a></span>';
        }
        $cards .= '            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="' . htmlspecialchars($p['href'], ENT_QUOTES) . '">' . htmlspecialchars($p['title']) . '</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">' . htmlspecialchars($p['desc']) . '</span>' . $meta . "</div>\n";
    }
    $cards .= '            <div class="mega__card mega__card--accent"><div class="mega__title-row"><a class="mega__title" href="products.html">All Products</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Compare deployment, air-gap readiness and pricing</span><span class="mega__meta"><a href="products.html">Open Catalog</a></span></div>';

    return <<<HTML
  <section class="related-band" aria-labelledby="related-products-heading">
    <div class="container">
      <div class="section-head section-head--light reveal">
        <span class="eyebrow">CraniumIT Products</span>
        <h2 id="related-products-heading">Explore related products</h2>
      </div>
      <div class="mega__grid reveal">
{$cards}
      </div>
    </div>
  </section>

HTML;
}

function faqSectionHtml(array $faqs): string
{
    $details = '';
    $i = 0;
    foreach ($faqs as $q => $a) {
        $open = $i === 0 ? ' open' : '';
        $details .= "          <details{$open}>\n";
        $details .= '            <summary>' . htmlspecialchars($q) . "</summary>\n";
        $details .= '            <p>' . htmlspecialchars($a) . "</p>\n";
        $details .= "          </details>\n";
        $i++;
    }

    return <<<HTML
  <section class="section section--soft" id="faq">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">FAQ</span>
        <h2>Frequently asked questions</h2>
      </div>
      <div class="faq reveal">
{$details}      </div>
    </div>
  </section>

HTML;
}

function faqJsonLd(string $pageUrl, array $faqs): string
{
  $items = [];
  foreach ($faqs as $q => $a) {
    $items[] = [
      '@type' => 'Question',
      'name' => $q,
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
    ];
  }
  $block = [
    '@type' => 'FAQPage',
    '@id' => $pageUrl . '#faq',
    'mainEntity' => $items,
  ];
  return json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function jumpGlanceHtml(array $jumps, array $glance): string
{
    $links = '';
    foreach ($jumps as $href => $label) {
        $links .= '        <a href="' . htmlspecialchars($href, ENT_QUOTES) . '">' . htmlspecialchars($label) . "</a>\n";
    }
    $cells = '';
    foreach ($glance as $k => $v) {
        $cells .= "          <div>\n            <span class=\"eyebrow\">" . htmlspecialchars($k) . "</span>\n            <p>{$v}</p>\n          </div>\n";
    }

    return <<<HTML
  <div class="jump-bar-wrap">
    <div class="container">
      <nav class="jump-bar" aria-label="On this page">
{$links}      </nav>
    </div>
  </div>

  <section class="section section--compact" aria-labelledby="at-a-glance-heading">
    <div class="container">
      <div class="section-head reveal">
        <h2 id="at-a-glance-heading">At a glance</h2>
      </div>
      <div class="at-a-glance reveal">
{$cells}      </div>
    </div>
  </section>

HTML;
}

function buildHead(string $file, string $title, string $desc, string $ogImage, string $jsonGraphInner): string
{
    $canonical = 'https://craniumit.com/' . $file;
    $titleEsc = htmlspecialchars($title, ENT_QUOTES);
    $descEsc = htmlspecialchars($desc, ENT_QUOTES);
    $ogEsc = htmlspecialchars($ogImage, ENT_QUOTES);

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{$titleEsc}</title>
  <meta name="description" content="{$descEsc}" />
  <meta name="theme-color" content="#040814" />
  <link rel="canonical" href="{$canonical}" />
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CraniumIT" />
  <meta property="og:url" content="{$canonical}" />
  <meta property="og:title" content="{$titleEsc}" />
  <meta property="og:description" content="{$descEsc}" />
  <meta property="og:image" content="{$ogEsc}" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{$titleEsc}" />
  <meta name="twitter:description" content="{$descEsc}" />
  <meta name="twitter:image" content="{$ogEsc}" />
  <link rel="alternate" type="text/plain" title="LLM index" href="https://craniumit.com/llms.txt" />
  <link rel="alternate" type="application/json" title="Site index API" href="https://craniumit.com/api/site-index.json" />
  <link rel="manifest" href="site.webmanifest" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400;500;600&amp;family=Sora:wght@600;700;800&amp;display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/brand/favicon-32.png" />
  <link rel="apple-touch-icon" href="assets/img/brand/apple-touch-icon.png" />
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
{$jsonGraphInner}
    ]
  }
  </script>
</head>
HTML;
}

$pages = [
    'cmms.html' => [
        'productKey' => 'cmms',
        'og' => 'https://craniumit.com/assets/img/solutions/solutions-software.jpg',
        'jumps' => ['#usability' => 'Usability', '#ai' => 'AI', '#capabilities' => 'Capabilities', '#deploy' => 'Deploy', '#biomedical' => 'Clinical', '#transformation' => 'Impact', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Local install, Docker (including high availability), or CraniumIT-managed SaaS.',
            'Air-gap' => 'On-prem OpenCMMS and local-model AI keep PHI and records on your network.',
            'Best for' => 'Hospitals, biomedical / HTM, facilities and multi-site plant maintenance.',
            'Pricing' => '<a href="cmms-pricing.html">OpenCMMS support &amp; pricing plans</a> · <a href="https://opencmms.198-251-72-41.nip.io/login" target="_blank" rel="noopener noreferrer">Live demo</a>',
        ],
        'softwareName' => 'OpenCMMS + AI Powered',
        'softwareDesc' => 'AI-powered computerized maintenance management for healthcare, biomedical engineering and facilities. Deploy locally, as SaaS, or on Docker.',
        'category' => 'BusinessApplication',
        'offerUrl' => 'https://craniumit.com/cmms-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/products.html', 'Products'],
            ['https://craniumit.com/cmms.html', 'OpenCMMS'],
        ],
        'faqs' => [
            'Can OpenCMMS run entirely on our own servers?' => 'Yes. OpenCMMS runs as a local install, on Docker (including high availability), or as CraniumIT-managed SaaS. Community is free; paid plans add support and optional cloud hosting, with the same feature set.',
            'Does the AI require sending patient data to the cloud?' => 'No. AI is optional. You bring your own model — including local Ollama or LM Studio — and keys are encrypted. Ask CMMS and Torque respect the same roles and audit trail as the rest of OpenCMMS.',
            'Is there a live demo?' => 'Yes. Try the hosted demo at https://opencmms.198-251-72-41.nip.io/login to explore the same OpenCMMS product your team would use.',
            'What makes OpenCMMS different for hospitals?' => 'Device profiles include UDI, GMDN, calibration, electrical safety, recalls and patient-safety fields — plus Torque briefings, Ask CMMS, recall watch and CVE triage for connected medical devices. Your data stays on your infrastructure.',
            'How is pricing structured?' => 'Every feature — including AI — is included on every plan; you pay for hosting, response times and customization hours. See cmms-pricing.html for Team, Business and Enterprise examples.',
        ],
        'pricing' => false,
    ],
    'cmms-pricing.html' => [
        'productKey' => 'cmms',
        'og' => 'https://craniumit.com/assets/img/brand/og-craniumit.jpg',
        'jumps' => ['#plans' => 'Plans', '#examples' => 'Examples', '#compare' => 'Compare', '#customization' => 'Customization', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Local, SaaS or Docker — toggle SaaS vs in-house support on the plans below.',
            'Air-gap' => 'Local / Docker in-house: you run servers; we provide support — data stays on your network.',
            'Best for' => 'Sizing support for single-site teams through enterprise hospital networks.',
            'Pricing' => 'Community free forever · paid plans from $9/user/mo (cloud Team, annual).',
        ],
        'softwareName' => 'OpenCMMS',
        'softwareDesc' => 'Support and hosting plans for OpenCMMS — local, SaaS or Docker.',
        'category' => 'BusinessApplication',
        'offerUrl' => 'https://craniumit.com/cmms-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/cmms.html', 'OpenCMMS'],
            ['https://craniumit.com/cmms-pricing.html', 'Pricing'],
        ],
        'faqs' => [
            'Are product features locked behind paid tiers?' => 'No. Community, Team, Business and Enterprise all include every OpenCMMS module and AI feature; paid tiers add hosting, SLAs and included customization hours.',
            'What is the difference between cloud and in-house pricing?' => 'SaaS plans include our hosting, backups and updates. Local / Docker in-house plans are lower because you own uptime and infrastructure; we provide expert support.',
            'Is customization available on the free Community plan?' => 'Yes. Engineering is billed hourly on any plan; Business and Enterprise include bundled hours used first.',
            'How do annual vs monthly cloud prices work?' => 'Annual billing is shown first on this page; month-to-month equivalents appear in brackets on SaaS cards.',
            'Can we get a quote for a hospital rollout?' => 'Contact us with your user count, sites and hosting preference — we will map Team, Business or Enterprise and optional onboarding packages.',
        ],
        'pricing' => true,
        'lowPrice' => '0',
        'highPrice' => '24000',
    ],
    'linknest.html' => [
        'productKey' => 'linknest',
        'jumps' => ['#capabilities' => 'Capabilities', '#features' => 'Features', '#enterprise' => 'Enterprise', '#use-cases' => 'Use cases', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Self-hosted PHP application on your infrastructure.',
            'Air-gap' => 'Runs without external SaaS — ideal for regulated intranets.',
            'Best for' => 'IT teams curating hundreds of internal application URLs.',
            'Pricing' => '<a href="linknest-pricing.html">LinkNest support &amp; pricing</a>',
        ],
        'softwareName' => 'LinkNest',
        'softwareDesc' => 'Self-hosted application portal and URL governance with SSO, health checks and audit.',
        'category' => 'BusinessApplication',
        'offerUrl' => 'https://craniumit.com/linknest-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/products.html', 'Products'],
            ['https://craniumit.com/linknest.html', 'LinkNest'],
        ],
        'faqs' => [
            'Must LinkNest run on our servers?' => 'Yes. LinkNest is self-hosted so link data, permissions and audit logs stay inside your environment.',
            'Does it support LDAP and SAML?' => 'Yes. SSO integrates with LDAP and SAML identity providers for the same login your staff already use.',
            'How does URL health monitoring work?' => 'Scheduled checks verify endpoints, TLS and response codes; unhealthy links surface in admin views and optional notifications.',
            'Can we govern thousands of links?' => 'Yes. Categories, permissions, version history and search are built for large enterprise catalogs.',
            'Where are pricing details?' => 'See linknest-pricing.html for Community through Enterprise support tiers.',
        ],
        'pricing' => false,
    ],
    'linknest-pricing.html' => [
        'productKey' => 'linknest',
        'jumps' => ['#plans' => 'Plans', '#examples' => 'Examples', '#compare' => 'Compare', '#customization' => 'Customization', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Cloud SaaS or in-house support — same product features on every tier.',
            'Air-gap' => 'In-house / private cloud options for intranets without outbound dependencies.',
            'Best for' => 'Teams sizing support for portal rollouts from dozens to thousands of links.',
            'Pricing' => 'Community free · paid cloud/in-house plans with SLAs and customization hours.',
        ],
        'softwareName' => 'LinkNest',
        'softwareDesc' => 'Support and hosting plans for LinkNest.',
        'category' => 'BusinessApplication',
        'offerUrl' => 'https://craniumit.com/linknest-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/linknest.html', 'LinkNest'],
            ['https://craniumit.com/linknest-pricing.html', 'Pricing'],
        ],
        'faqs' => [
            'Do paid plans unlock more features?' => 'No. All tiers include the full LinkNest portal, governance and monitoring feature set.',
            'What does cloud SaaS include?' => 'We host, patch and back up the application; tiers differ by isolation, response times and included engineering hours.',
            'Can we stay self-hosted on a paid plan?' => 'Yes. In-house support plans keep the app on your servers with CraniumIT expert backing.',
            'Are customization hours pooled annually?' => 'Business and Enterprise include onboarding or customization hours per year; additional work is available hourly.',
            'Need a formal quote?' => 'Use contact.html with your user count and hosting preference.',
        ],
        'pricing' => true,
        'lowPrice' => '0',
        'highPrice' => '24000',
    ],
    'mercury.html' => [
        'productKey' => 'mercury',
        'jumps' => ['#capabilities' => 'Capabilities', '#hidden-features' => 'Deep features', '#use-cases' => 'Use cases', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Windows desktop install — complete local mail stack.',
            'Air-gap' => 'No cloud account; mail never leaves your lab network.',
            'Best for' => 'Developers, QA, training labs and local email integration tests.',
            'Pricing' => '<a href="mercury-pricing.html">Mercury support &amp; pricing</a>',
        ],
        'softwareName' => 'Mercury Mail Server',
        'softwareDesc' => 'Local SMTP, POP3 and IMAP mail server with browser admin for dev and QA.',
        'category' => 'DeveloperApplication',
        'offerUrl' => 'https://craniumit.com/mercury-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/products.html', 'Products'],
            ['https://craniumit.com/mercury.html', 'Mercury Mail Server'],
        ],
        'faqs' => [
            'Is Mercury intended for production internet mail?' => 'It is built for dev, QA, labs and training — a complete local stack without external relay dependencies.',
            'Which protocols are supported?' => 'SMTP, POP3 and IMAP with a browser control panel, webmail and exportable client profiles.',
            'Does it require internet access?' => 'No. It runs self-contained on Windows for air-gapped environments.',
            'Can we create many mailboxes quickly?' => 'Yes. The admin UI supports bulk mailbox setup, health views and scripted workflows for test teams.',
            'Where is pricing published?' => 'See mercury-pricing.html for Community and paid support tiers.',
        ],
        'pricing' => false,
    ],
    'mercury-pricing.html' => [
        'productKey' => 'mercury',
        'jumps' => ['#plans' => 'Plans', '#examples' => 'Examples', '#compare' => 'Compare', '#customization' => 'Customization', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Licensed per environment; cloud support optional on paid tiers.',
            'Air-gap' => 'Core product is local Windows — ideal for offline labs.',
            'Best for' => 'Organizations standardizing dev/QA mail with vendor support.',
            'Pricing' => 'Community free · Team/Business/Enterprise support with SLAs.',
        ],
        'softwareName' => 'Mercury Mail Server',
        'softwareDesc' => 'Support plans for Mercury Mail Server.',
        'category' => 'DeveloperApplication',
        'offerUrl' => 'https://craniumit.com/mercury-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/mercury.html', 'Mercury Mail Server'],
            ['https://craniumit.com/mercury-pricing.html', 'Pricing'],
        ],
        'faqs' => [
            'Is Community enough for a small lab?' => 'Yes. Community includes the full mail stack; paid plans add response-time support and optional customization.',
            'What is included in Business?' => 'Faster support SLAs, included onboarding hours and optional cloud-adjacent services where applicable.',
            'Can we buy engineering time without upgrading?' => 'Hourly customization is available on every tier.',
            'Do plans differ by seat count?' => 'Support tiers map to team size and SLA needs; the software feature set is unchanged.',
            'How do we request Enterprise pricing?' => 'Contact CraniumIT with lab count, HA requirements and support coverage needs.',
        ],
        'pricing' => true,
        'lowPrice' => '0',
        'highPrice' => '24000',
    ],
    'browser-launcher.html' => [
        'productKey' => 'browser-launcher',
        'jumps' => ['#capabilities' => 'Capabilities', '#screenshots' => 'Screenshots', '#use-cases-developers' => 'Developers', '#use-cases-enterprise' => 'Enterprise', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Chrome / Edge Manifest V3 extension — local-first control panel.',
            'Air-gap' => 'Version and launch logic runs on the workstation; no cloud dependency.',
            'Best for' => 'Teams standardizing Chrome, Edge and WSL browser fleets.',
            'Pricing' => '<a href="browser-launcher-pricing.html">Browser Launcher pricing</a>',
        ],
        'softwareName' => 'Browser Launcher Pro',
        'softwareDesc' => 'Manifest V3 extension to launch, version-track and update browsers and WSL distros.',
        'category' => 'DeveloperApplication',
        'offerUrl' => 'https://craniumit.com/browser-launcher-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/products.html', 'Products'],
            ['https://craniumit.com/browser-launcher.html', 'Browser Launcher Pro'],
        ],
        'faqs' => [
            'Which browsers are supported?' => 'Google Chrome and Microsoft Edge channels, plus coordinated launches into WSL Linux browser builds.',
            'Is data sent to CraniumIT cloud?' => 'No. Browser Launcher Pro is local-first; diagnostics and version data stay on the workstation.',
            'Can enterprises enforce standard browser versions?' => 'Yes. Policies, update orchestration and diagnostics are built for managed desktop teams.',
            'Does it work with WSL?' => 'Yes. It tracks distros and launches browsers across Windows and WSL from one panel.',
            'Where are support plans listed?' => 'See browser-launcher-pricing.html for tier details.',
        ],
        'pricing' => false,
    ],
    'browser-launcher-pricing.html' => [
        'productKey' => 'browser-launcher',
        'jumps' => ['#plans' => 'Plans', '#examples' => 'Examples', '#compare' => 'Compare', '#customization' => 'Customization', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Extension deployment via your browser management tooling.',
            'Air-gap' => 'Suited to secure desktops that cannot rely on cloud broker services.',
            'Best for' => 'Enterprises rolling out browser governance with vendor SLAs.',
            'Pricing' => 'Community free · paid support with customization pools.',
        ],
        'softwareName' => 'Browser Launcher Pro',
        'softwareDesc' => 'Support plans for Browser Launcher Pro.',
        'category' => 'DeveloperApplication',
        'offerUrl' => 'https://craniumit.com/browser-launcher-pricing.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/browser-launcher.html', 'Browser Launcher Pro'],
            ['https://craniumit.com/browser-launcher-pricing.html', 'Pricing'],
        ],
        'faqs' => [
            'Are extension features gated by plan?' => 'All plans include the full extension capability; paid tiers add support SLAs and services.',
            'Can we deploy via Group Policy or MDM?' => 'Yes. Packages align with standard enterprise browser extension deployment practices.',
            'Is customization available for integrations?' => 'Engineering hours can extend policies, telemetry hooks or rollout automation.',
            'What does Enterprise add?' => 'Named contacts, faster critical response and larger included customization pools.',
            'Need a quote?' => 'Contact us with seat count and deployment model.',
        ],
        'pricing' => true,
        'lowPrice' => '0',
        'highPrice' => '24000',
    ],
    'ssl-forge.html' => [
        'productKey' => 'ssl-forge',
        'jumps' => ['#capabilities' => 'Capabilities', '#use-cases-enterprise' => 'Enterprise', '#use-cases-devops' => 'DevOps', '#faq' => 'FAQ'],
        'glance' => [
            'Deployment' => 'Self-hosted PHP + SQLite with browser-side crypto.',
            'Air-gap' => 'Private keys never leave the browser; server probes stay on your network.',
            'Best for' => 'PKI, TLS inspection and certificate governance teams.',
            'Pricing' => '<a href="contact.html">Contact for deployment &amp; support</a>',
        ],
        'softwareName' => 'SSL Forge',
        'softwareDesc' => 'Browser-first SSL and PKI toolkit for CSRs, chain validation and TLS probes.',
        'category' => 'SecurityApplication',
        'offerUrl' => 'https://craniumit.com/contact.html',
        'breadcrumb' => [
            ['https://craniumit.com/', 'Home'],
            ['https://craniumit.com/products.html', 'Products'],
            ['https://craniumit.com/ssl-forge.html', 'SSL Forge'],
        ],
        'faqs' => [
            'Do private keys leave the browser?' => 'No. Sensitive generation and parsing run entirely client-side; the backend handles server-safe probes only.',
            'Can SSL Forge run air-gapped?' => 'Yes. Self-host on an internal network without requiring external certificate SaaS.',
            'What server-side checks are included?' => 'TLS handshakes, chain validation, OCSP/CRL lookups, Certificate Transparency queries and graded URL checks.',
            'Who should use SSL Forge?' => 'Security, platform and DevOps teams managing internal CA workflows and production certificate hygiene.',
            'How do we license or deploy it?' => 'Contact CraniumIT for packaging, hardening guidance and optional support.',
        ],
        'pricing' => false,
    ],
];

function breadcrumbJson(array $crumbs, string $pageUrl): string
{
    $items = [];
    $pos = 1;
    foreach ($crumbs as $c) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => $c[1],
            'item' => $c[0],
        ];
    }
    $block = [
        '@type' => 'BreadcrumbList',
        '@id' => $pageUrl . '#breadcrumb',
        'itemListElement' => $items,
    ];
    return json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function softwareJson(array $cfg, string $pageUrl, bool $isPricing): string
{
    $app = [
        '@type' => 'SoftwareApplication',
        '@id' => preg_replace('/-pricing\.html$/', '.html', $pageUrl) . '#software',
        'name' => $cfg['softwareName'],
        'description' => $cfg['softwareDesc'],
        'applicationCategory' => $cfg['category'],
        'operatingSystem' => 'Web',
        'publisher' => ['@id' => 'https://craniumit.com/#organization'],
        'url' => $pageUrl,
    ];
    if ($isPricing && isset($cfg['lowPrice'])) {
        $app['offers'] = [
            '@type' => 'AggregateOffer',
            'url' => $cfg['offerUrl'],
            'priceCurrency' => 'USD',
            'lowPrice' => $cfg['lowPrice'],
            'highPrice' => $cfg['highPrice'],
            'offerCount' => '4',
        ];
    } else {
        $app['offers'] = [
            '@type' => 'Offer',
            'url' => $cfg['offerUrl'],
        ];
    }
    return json_encode($app, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

foreach ($pages as $file => $cfg) {
    $path = $root . '/' . $file;
    if (!is_readable($path)) {
        echo "SKIP missing: $file\n";
        continue;
    }
    $html = file_get_contents($path);

    if (!preg_match('/<title>(.*?)<\/title>/s', $html, $tm)) {
        echo "FAIL title: $file\n";
        continue;
    }
    if (!preg_match('/<meta name="description" content="([^"]*)"/', $html, $dm)) {
        echo "FAIL desc: $file\n";
        continue;
    }
    $title = html_entity_decode(trim($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $desc = html_entity_decode($dm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');

    if (!preg_match('/<\/header>\s*(.*?)\s*(?:<!-- =+\s*FOOTER|<footer class="footer")/s', $html, $bm)) {
        echo "FAIL body: $file\n";
        continue;
    }
    $bodyInner = $bm[1];

    // Pricing anchor ids
    if (!empty($cfg['pricing'])) {
        $bodyInner = preg_replace(
            '/(<section class="section section--soft">\s*<div class="container">\s*<div class="section-head reveal">\s*<span class="eyebrow">Compare<\/span>)/',
            '<section class="section section--soft" id="compare">' . "\n    <div class=\"container\">\n      <div class=\"section-head reveal\">\n        <span class=\"eyebrow\">Compare</span>",
            $bodyInner,
            1
        );
        $bodyInner = preg_replace(
            '/(<section class="section">\s*<div class="container">\s*<div class="section-head reveal">\s*<span class="eyebrow">Customization<\/span>)/',
            '<section class="section" id="customization">' . "\n    <div class=\"container\">\n      <div class=\"section-head reveal\">\n        <span class=\"eyebrow\">Customization</span>",
            $bodyInner,
            1
        );
        if (!preg_match('/id="examples"/', $bodyInner)) {
            $bodyInner = preg_replace(
                '/(<section class="section">\s*<div class="container">\s*<div class="section-head reveal">\s*<span class="eyebrow">Examples<\/span>)/',
                '<section class="section" id="examples">' . "\n    <div class=\"container\">\n      <div class=\"section-head reveal\">\n        <span class=\"eyebrow\">Examples</span>",
                $bodyInner,
                1
            );
        }
    }

    if (!preg_match('/^(\s*<!-- =+ PAGE HERO =+ -->\s*)?(<section class="page-hero[^"]*"[^>]*>.*?<\/section>)/s', $bodyInner, $hm)) {
        echo "FAIL hero: $file\n";
        continue;
    }
    $afterHero = substr($bodyInner, strlen($hm[0]));
    $heroBlock = $hm[0];

    $inject = jumpGlanceHtml($cfg['jumps'], $cfg['glance']);
    $mainBody = $heroBlock . "\n" . $inject . $afterHero;

    if (!preg_match('/\bid="faq"\b/', $mainBody)) {
        $faq = faqSectionHtml($cfg['faqs']);
        if (preg_match('/(\s*<!-- =+ CTA =+ -->)/', $mainBody, $ctaM, PREG_OFFSET_CAPTURE)) {
            $pos = $ctaM[0][1];
            $mainBody = substr($mainBody, 0, $pos) . "\n" . $faq . substr($mainBody, $pos);
        } else {
            $mainBody = preg_replace(
                '/(\s*<section class="section">\s*<div class="container">\s*<div class="cta )/',
                "\n" . $faq . '$1',
                $mainBody,
                1
            ) ?: ($mainBody . "\n" . $faq);
        }
    }

    $related = relatedBandHtml($cfg['productKey'], $allProducts);
    if (preg_match('/(\s*<!-- =+ FOOTER)/', $mainBody)) {
        $mainBody = preg_replace('/(\s*<!-- =+ FOOTER)/', "\n" . $related . '$1', $mainBody, 1);
    } else {
        $mainBody = preg_replace('/(\s*<section class="section">\s*<div class="container">\s*<div class="cta cta--photo)/', "\n" . $related . '$1', $mainBody, 1)
            ?: ($mainBody . "\n" . $related);
    }

    $pageUrl = 'https://craniumit.com/' . $file;
    $isPricing = !empty($cfg['pricing']);
    $og = $cfg['og'] ?? 'https://craniumit.com/assets/img/brand/og-craniumit.jpg';

    $graph = $orgBlock . ",\n"
        . breadcrumbJson($cfg['breadcrumb'], $pageUrl) . ",\n"
        . softwareJson($cfg, $pageUrl, $isPricing) . ",\n"
        . faqJsonLd($pageUrl, $cfg['faqs']);

    $head = buildHead($file, $title, $desc, $og, $graph);
    $out = $head . "\n<body>\n\n"
        . $headerSnippet . "\n\n"
        . "  <main id=\"main-content\">\n\n"
        . $mainBody
        . "\n  </main>\n\n"
        . $footerSnippet . "\n</body>\n</html>\n";

    file_put_contents($path, $out);
    echo "OK $file\n";
}