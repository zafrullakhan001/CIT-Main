<?php
declare(strict_types=1);

/**
 * One-shot: build RelayDesk product + pricing pages and patch site nav/footer/catalog.
 * Run: php scripts/add-relaydesk.php
 */

$root = dirname(__DIR__);

$megaCard = <<<'HTML'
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

$footerLi = '          <li><a href="relaydesk.html">RelayDesk</a> &middot; <a href="relaydesk-pricing.html">Pricing</a></li>' . "\n";

$markerAccent = '            <div class="mega__card mega__card--accent">';
$sslFooter = '          <li><a href="ssl-forge.html">SSL Forge</a></li>';

function patchNavFooter(string $html, string $megaCard, string $footerLi, string $markerAccent, string $sslFooter): string
{
    if (!str_contains($html, 'href="relaydesk.html"')) {
        if (str_contains($html, $markerAccent)) {
            $html = str_replace($markerAccent, $megaCard . "\n" . $markerAccent, $html);
        }
    }
    if (!str_contains($html, 'href="relaydesk.html">RelayDesk</a> &middot;')) {
        if (str_contains($html, $sslFooter)) {
            $html = str_replace($sslFooter, $footerLi . $sslFooter, $html);
        }
    }
    return $html;
}

// --- Product page body (main content between header end and related-band) ---
$productMain = <<<'HTML'
<main id="main-content">

  <section class="page-hero page-hero--photo page-hero--relaydesk">
    <div class="container">
      <span class="eyebrow">RelayDesk</span>
      <h1>Remote screen sharing that waits for your approval</h1>
      <p>
        Share a window or monitor from the browser. Read out a 9-digit room code.
        Nothing is sent until you accept the person on the other side — encrypted
        end to end, with an optional quantum-safe layer. Free for everyone.
      </p>
      <div class="page-hero__actions">
        <a href="https://relaydesk.198-251-72-41.nip.io/" class="btn btn--accent" target="_blank" rel="noopener noreferrer">Open RelayDesk</a>
        <a href="relaydesk-pricing.html" class="btn btn--ghost">Free forever</a>
        <a href="#capabilities" class="btn btn--ghost">Explore Features</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.html">Home</a>
        <span class="sep">/</span>
        <a href="products.html">Products</a>
        <span class="sep">/</span>
        <span>RelayDesk</span>
      </nav>
    </div>
  </section>
  <div class="jump-bar-wrap">
    <div class="container">
      <nav class="jump-bar" aria-label="On this page">
        <a href="#capabilities">Capabilities</a>
        <a href="#security">Security</a>
        <a href="#how-it-works">How it works</a>
        <a href="#faq">FAQ</a>
      </nav>
    </div>
  </div>

  <section class="section section--compact" aria-labelledby="at-a-glance-heading">
    <div class="container">
      <div class="section-head reveal">
        <h2 id="at-a-glance-heading">At a glance</h2>
      </div>
      <div class="at-a-glance reveal">
          <div>
            <span class="eyebrow">Deployment</span>
            <p>Free public cloud app — browser, Windows desktop, and Android.</p>
          </div>
          <div>
            <span class="eyebrow">Privacy</span>
            <p>Peer-to-peer media; servers broker handshakes and never see your screen.</p>
          </div>
          <div>
            <span class="eyebrow">Best for</span>
            <p>Support, training, collaboration, and anyone who needs a quick secure share.</p>
          </div>
          <div>
            <span class="eyebrow">Pricing</span>
            <p><a href="relaydesk-pricing.html">$0 — free for the world</a></p>
          </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container split split--media">
      <div class="split__body reveal reveal--left">
        <span class="eyebrow">What It Is</span>
        <h2>A room code, your approval, and an encrypted picture</h2>
        <p>
          RelayDesk is remote screen sharing built around consent. You pick a window or
          monitor, get a 9-digit code, and approve every join. Viewers see the remote
          screen in real time; remote control stays off until you grant it.
        </p>
        <p>
          No account. No ads. No tracking. Chat, files, and voice travel peer to peer.
          Optional Quantum-safe adds ML-KEM-768 + X25519 on top of DTLS when both
          browsers support it.
        </p>
        <ul class="split__list">
          <li><span class="tick">&#10003;</span> Host approval before any media is relayed</li>
          <li><span class="tick">&#10003;</span> Rooms of up to 50 with live quality and safety-code readout</li>
          <li><span class="tick">&#10003;</span> Draw, chat, files, voice, polls, and local recordings</li>
          <li><span class="tick">&#10003;</span> Free forever for everyone on the public service</li>
        </ul>
        <div class="sector__tags">
          <span>Screen Share</span>
          <span>E2E Encryption</span>
          <span>Quantum-Safe</span>
          <span>No Account</span>
          <span>Free</span>
        </div>
      </div>
      <div class="reveal reveal--right">
        <div class="sf-panel">
          <span class="sf-panel__mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
          </span>
          <h3 class="sf-panel__title">RelayDesk Session Toolkit</h3>
          <ul class="sf-caps">
            <li><span>9-digit room code</span></li>
            <li><span>Manual join approval</span></li>
            <li><span>Safety code verify</span></li>
            <li><span>Quantum-safe option</span></li>
            <li><span>Remote control grant</span></li>
            <li><span>Chat · files · voice</span></li>
            <li><span>Annotate &amp; blur</span></li>
            <li><span>Local recordings</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--soft" id="capabilities">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Core Capabilities</span>
        <h2>Everything you need for a real remote session</h2>
        <p>A room code and your approval are the start. These tools are built into the share so the session feels complete.</p>
      </div>
      <div class="grid grid-3">
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
          <h3>Approval-first joins</h3>
          <p>Every viewer shows name, email, viewer id, IP, browser, and approximate place. You accept or deny; requests expire if ignored.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
          <h3>Quantum-safe when you ask</h3>
          <p>Optional ML-KEM-768 + X25519 layer wraps picture, voice, chat, and control in AES-256-GCM on top of DTLS. Off until you turn it on.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></span>
          <h3>Monitor, window, or phone</h3>
          <p>Browser, Windows desktop app, or Android. Switch what you share without ending the room. Let one viewer present for everyone.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span>
          <h3>Draw on the live picture</h3>
          <p>Pen and shapes stay lined up for host and viewers. Blur boxes hide parts of the preview you do not want sent.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
          <h3>Chat, files, and voice</h3>
          <p>Peer-to-peer chat and files. Voice with mic/speaker test. Optional in-browser read-aloud for chat. Host-run floor with raised hands.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg></span>
          <h3>Remote control on grant</h3>
          <p>Off by default. Up to five controllers. Host can revoke anytime, including Ctrl+Alt+Shift+R on desktop. Clipboard travel only while control is granted.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
          <h3>Same code for 30 days</h3>
          <p>Stop and start again from the same browser with the same 9-digit code. Server keeps only a hash. Rotate to block new joins.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></span>
          <h3>Recordings stay local</h3>
          <p>Recording and screenshots stay on the device. The room is told when recording starts or stops. Desktop app keeps a recordings library.</p>
        </article>
        <article class="card reveal">
          <span class="card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
          <h3>Pause, blackout, polls</h3>
          <p>Freeze or black the picture. Start polls and viewer questions from the session bar. Drop to a lighter stream when the link struggles.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section" id="security">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Security Is The Product</span>
        <h2>Your screen never leaves your control</h2>
        <p>Each control exists to reduce what a compromised or curious server could ever do.</p>
      </div>
      <div class="grid grid-2">
        <article class="advantage reveal">
          <span class="advantage__num">01</span>
          <div>
            <h3>End-to-end media encryption</h3>
            <p>Video, audio and control use WebRTC DTLS-SRTP peer to peer. The signaling server only brokers the handshake and never receives the screen.</p>
          </div>
        </article>
        <article class="advantage reveal">
          <span class="advantage__num">02</span>
          <div>
            <h3>Room codes stored as hashes</h3>
            <p>Codes come from a cryptographic RNG and are stored only as HMAC hashes. Rotate one to stop new joins without kicking people already in.</p>
          </div>
        </article>
        <article class="advantage reveal">
          <span class="advantage__num">03</span>
          <div>
            <h3>Verifiable safety code</h3>
            <p>Derived from both DTLS fingerprints. If it mismatches on either side, disconnect — something may be terminating encryption in the middle.</p>
          </div>
        </article>
        <article class="advantage reveal">
          <span class="advantage__num">04</span>
          <div>
            <h3>No account, no tracking, no ads</h3>
            <p>Nothing to sign up for. No analytics, fingerprinting, or advertising. Connection metadata is kept only to stop abuse — never sold or shared for ads.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--soft" id="how-it-works">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Four Steps</span>
        <h2>No account required</h2>
      </div>
      <div class="process">
        <article class="process__step reveal reveal--left">
          <span class="process__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg></span>
          <h3>Share</h3>
          <p>The host picks a screen and the browser hands over an encrypted capture stream.</p>
        </article>
        <article class="process__step reveal">
          <span class="process__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M9 18h6"/></svg></span>
          <h3>Read the code</h3>
          <p>A 9-digit room code appears. Read it to the other person over any channel you trust.</p>
        </article>
        <article class="process__step reveal">
          <span class="process__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
          <h3>Approve</h3>
          <p>The host sees who is asking and accepts or denies. The request auto-expires otherwise.</p>
        </article>
        <article class="process__step reveal reveal--right">
          <span class="process__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg></span>
          <h3>Verify</h3>
          <p>Both sides compare the safety code. If it differs, disconnect.</p>
        </article>
      </div>
      <p class="sf-note reveal" style="margin-top:2rem;">
        Open the live app at
        <a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">relaydesk.198-251-72-41.nip.io</a>
        — free for the world, no signup.
      </p>
    </div>
  </section>

  <section class="section" id="faq">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">FAQ</span>
        <h2>Questions people ask before they share a screen</h2>
      </div>
      <div class="faq reveal">
          <details open>
            <summary>Is RelayDesk really free?</summary>
            <p>Yes. The public RelayDesk service is free forever for everyone. Contact CraniumIT if you need a private or on-premises deployment.</p>
          </details>
          <details>
            <summary>Do I need an account or an install?</summary>
            <p>No for viewing or basic PC sharing — both run in a current browser. For remote control on a computer, install the desktop app or pair the Control helper. Android sharing uses the APK.</p>
          </details>
          <details>
            <summary>Can someone join with only the code?</summary>
            <p>No. The code gets them as far as a request. The server does not connect the call until you accept that person.</p>
          </details>
          <details>
            <summary>Is the screen encrypted?</summary>
            <p>Media and control are encrypted between browsers with WebRTC (DTLS-SRTP). Turn on Quantum-safe for a second ML-KEM-768 and X25519 layer. Compare the safety code on both sides.</p>
          </details>
          <details>
            <summary>Where do I open the app?</summary>
            <p>Use <a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">https://relaydesk.198-251-72-41.nip.io/</a> or see <a href="relaydesk-pricing.html">pricing</a> (Free forever).</p>
          </details>
      </div>
    </div>
  </section>

HTML;

$relatedBand = <<<'HTML'
  <section class="related-band" aria-labelledby="related-products-heading">
    <div class="container">
      <div class="section-head section-head--light reveal">
        <span class="eyebrow">CraniumIT Products</span>
        <h2 id="related-products-heading">Explore related products</h2>
      </div>
      <div class="mega__grid reveal">
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="cmms.html">OpenCMMS</a><span class="mega__badge">AI</span><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">AI-powered CMMS — local, SaaS or Docker</span><span class="mega__meta"><a href="cmms-pricing.html">Pricing</a><a href="https://opencmms.198-251-72-41.nip.io/login" target="_blank" rel="noopener noreferrer">Live Demo</a></span></div>
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="linknest.html">LinkNest</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Application portal &amp; URL governance</span><span class="mega__meta"><a href="linknest-pricing.html">Pricing</a></span></div>
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="mercury.html">Mercury Mail Server</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Local SMTP &middot; POP3 &middot; IMAP</span><span class="mega__meta"><a href="mercury-pricing.html">Pricing</a></span></div>
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="browser-launcher.html">Browser Launcher Pro</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Windows &amp; WSL browser control</span><span class="mega__meta"><a href="browser-launcher-pricing.html">Pricing</a></span></div>
            <div class="mega__card"><div class="mega__title-row"><a class="mega__title" href="ssl-forge.html">SSL Forge</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Browser-first SSL / PKI toolkit</span><span class="mega__meta"><a href="contact.html?product=ssl-forge">Request Demo</a></span></div>
            <div class="mega__card mega__card--accent"><div class="mega__title-row"><a class="mega__title" href="products.html">All Products</a><span class="mega__arrow" aria-hidden="true">&rarr;</span></div><span class="mega__desc">Compare deployment, air-gap readiness and pricing</span><span class="mega__meta"><a href="products.html">Open Catalog</a></span></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta cta--photo reveal">
        <h2>Share a screen securely — free for the world</h2>
        <p>Open RelayDesk in your browser, read a room code, and approve every join. No account required.</p>
        <a href="https://relaydesk.198-251-72-41.nip.io/" class="btn btn--accent" target="_blank" rel="noopener noreferrer">Open RelayDesk</a>
      </div>
    </div>
  </section>
  </main>

HTML;

$pricingMain = <<<'HTML'
<main id="main-content">

<section class="page-hero page-hero--photo page-hero--relaydesk">
    <div class="container">
      <span class="eyebrow">RelayDesk Pricing</span>
      <h1>Free forever for everyone</h1>
      <p>
        RelayDesk is free for the world — no tiers, no per-user fees, no signup wall.
        Open the app and share a screen. Contact us only if you need a private or on-premises deployment.
      </p>
      <div class="page-hero__actions">
        <a href="https://relaydesk.198-251-72-41.nip.io/" class="btn btn--accent" target="_blank" rel="noopener noreferrer">Open RelayDesk</a>
        <a href="#plans" class="btn btn--ghost">See the plan</a>
        <a href="contact.html?product=relaydesk" class="btn btn--ghost">Private deployment</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.html">Home</a>
        <span class="sep">/</span>
        <a href="relaydesk.html">RelayDesk</a>
        <span class="sep">/</span>
        <span>Pricing</span>
      </nav>
    </div>
  </section>
  <div class="jump-bar-wrap">
    <div class="container">
      <nav class="jump-bar" aria-label="On this page">
        <a href="#plans">Plan</a>
        <a href="#private">Private deploy</a>
        <a href="#faq">FAQ</a>
      </nav>
    </div>
  </div>

  <section class="section section--compact" aria-labelledby="at-a-glance-heading">
    <div class="container">
      <div class="section-head reveal">
        <h2 id="at-a-glance-heading">At a glance</h2>
      </div>
      <div class="at-a-glance reveal">
          <div>
            <span class="eyebrow">Public service</span>
            <p>$0 forever — browser, desktop, and Android clients.</p>
          </div>
          <div>
            <span class="eyebrow">Accounts</span>
            <p>None required. No ads, no tracking, no freemium gates.</p>
          </div>
          <div>
            <span class="eyebrow">Best for</span>
            <p>Anyone who needs secure remote screen sharing today.</p>
          </div>
          <div>
            <span class="eyebrow">Enterprise</span>
            <p>Contact us for private / on-prem RelayDesk deployments.</p>
          </div>
      </div>
    </div>
  </section>

  <section class="section section--soft" id="plans">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Plan</span>
        <h2>One plan: Free forever</h2>
        <p>Unlike our other products, RelayDesk has no Team / Business / Enterprise paid tiers on the public service.</p>
      </div>
      <div class="price">
        <div class="price__grid" style="grid-template-columns: minmax(0, 28rem); justify-content: center;">
          <article class="price-card price-card--featured" id="plan-free">
            <span class="price-card__ribbon">For the world</span>
            <h3>Free</h3>
            <p class="price-card__size">Everyone, everywhere</p>
            <div class="price-card__price">
              <span class="price-card__amount">$0</span>
              <span class="price-card__unit">free forever</span>
              <span class="price-card__min">No account · no credit card</span>
            </div>
            <p class="price-card__audience">Support, training, friends, teams — open the app and share.</p>
            <p class="price-card__meta">Public cloud service operated by CraniumIT</p>
            <p class="price-card__meta">Full feature set of the live RelayDesk app</p>
            <ul>
              <li>Encrypted screen share with host approval</li>
              <li>Optional quantum-safe layer</li>
              <li>Rooms of up to 50 viewers</li>
              <li>Chat, files, voice, annotate, local recordings</li>
              <li>Remote control only when the host grants it</li>
              <li>Browser, Windows desktop, and Android</li>
            </ul>
            <a href="https://relaydesk.198-251-72-41.nip.io/" class="btn btn--accent" target="_blank" rel="noopener noreferrer">Open RelayDesk</a>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="private">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">Private Deployment</span>
        <h2>Need RelayDesk on your own network?</h2>
        <p>Regulated or air-gapped environments can ask CraniumIT about a private RelayDesk instance. Pricing for private deployments is quoted per engagement — the public service stays free.</p>
      </div>
      <div class="page-hero__actions reveal">
        <a href="contact.html?product=relaydesk&amp;plan=Private" class="btn btn--outline">Ask about private deployment</a>
        <a href="relaydesk.html" class="btn btn--ghost">Product overview</a>
      </div>
    </div>
  </section>

  <section class="section section--soft" id="faq">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow">FAQ</span>
        <h2>Pricing questions</h2>
      </div>
      <div class="faq reveal">
          <details open>
            <summary>Is there a catch to the free plan?</summary>
            <p>No. The public RelayDesk service is free forever. We keep minimal connection metadata to stop abuse; we never sell it or use it for advertising.</p>
          </details>
          <details>
            <summary>Will you add paid tiers later?</summary>
            <p>The public product is positioned as free for the world. If that changes, this page will be updated. Private deployments are already available by quote.</p>
          </details>
          <details>
            <summary>How do I get started?</summary>
            <p>Open <a href="https://relaydesk.198-251-72-41.nip.io/" target="_blank" rel="noopener noreferrer">the live app</a>, choose Share or Connect, and go.</p>
          </details>
          <details>
            <summary>Who do I contact for a private instance?</summary>
            <p>Use <a href="contact.html?product=relaydesk">contact.html?product=relaydesk</a> or email info@craniumit.com.</p>
          </details>
      </div>
    </div>
  </section>

HTML;

// Build product page from ssl-forge skeleton (header/footer already present)
$skel = file_get_contents($root . '/relaydesk.html');
if ($skel === false) {
    fwrite(STDERR, "Missing relaydesk.html skeleton\n");
    exit(1);
}

// Replace head title/meta/JSON-LD via regex on title through ld+json script end is hard; rebuild head from skeleton pieces
$headStart = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RelayDesk — Free Encrypted Remote Screen Sharing | CraniumIT</title>
  <meta name="description" content="RelayDesk is free encrypted remote screen sharing with a 9-digit room code and host approval. Peer-to-peer WebRTC, optional quantum-safe layer, chat, files, voice and local recordings. No account required." />
  <meta name="theme-color" content="#040814" />
  <link rel="canonical" href="https://craniumit.com/relaydesk.html" />
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CraniumIT" />
  <meta property="og:url" content="https://craniumit.com/relaydesk.html" />
  <meta property="og:title" content="RelayDesk — Free Encrypted Remote Screen Sharing | CraniumIT" />
  <meta property="og:description" content="RelayDesk is free encrypted remote screen sharing with a 9-digit room code and host approval. Peer-to-peer WebRTC, optional quantum-safe layer. No account required." />
  <meta property="og:image" content="https://craniumit.com/assets/img/brand/og-craniumit.jpg" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="RelayDesk — Free Encrypted Remote Screen Sharing | CraniumIT" />
  <meta name="twitter:description" content="RelayDesk is free encrypted remote screen sharing with a 9-digit room code and host approval. Peer-to-peer WebRTC, optional quantum-safe layer. No account required." />
  <meta name="twitter:image" content="https://craniumit.com/assets/img/brand/og-craniumit.jpg" />
  <link rel="alternate" type="text/plain" title="LLM index" href="https://craniumit.com/llms.txt" />
  <link rel="alternate" type="application/json" title="Site index API" href="https://craniumit.com/api/site-index.json" />
  <link rel="manifest" href="site.webmanifest" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&amp;family=IBM+Plex+Sans:wght@400;500;600;700&amp;family=Space+Grotesk:wght@500;600;700&amp;display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/styles.css?v=4" />
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/brand/favicon-32.png" />
  <link rel="apple-touch-icon" href="assets/img/brand/apple-touch-icon.png" />
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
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
      },
{
    "@type": "BreadcrumbList",
    "@id": "https://craniumit.com/relaydesk.html#breadcrumb",
    "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://craniumit.com/"},
        {"@type": "ListItem", "position": 2, "name": "Products", "item": "https://craniumit.com/products.html"},
        {"@type": "ListItem", "position": 3, "name": "RelayDesk", "item": "https://craniumit.com/relaydesk.html"}
    ]
},
{
    "@type": "SoftwareApplication",
    "@id": "https://craniumit.com/relaydesk.html#software",
    "name": "RelayDesk",
    "description": "Free encrypted remote screen sharing with room codes, host approval, and optional quantum-safe encryption.",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "Web, Windows, Android",
    "publisher": {"@id": "https://craniumit.com/#organization"},
    "url": "https://craniumit.com/relaydesk.html",
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD",
        "url": "https://craniumit.com/relaydesk-pricing.html"
    }
},
{
    "@type": "FAQPage",
    "@id": "https://craniumit.com/relaydesk.html#faq",
    "mainEntity": [
        {"@type": "Question", "name": "Is RelayDesk really free?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. The public RelayDesk service is free forever for everyone."}},
        {"@type": "Question", "name": "Do I need an account?", "acceptedAnswer": {"@type": "Answer", "text": "No. Viewing and basic PC sharing run in a current browser without signup."}},
        {"@type": "Question", "name": "Is the screen encrypted?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. Media uses WebRTC DTLS-SRTP peer to peer. Optional Quantum-safe adds ML-KEM-768 and X25519."}},
        {"@type": "Question", "name": "Where is the live app?", "acceptedAnswer": {"@type": "Answer", "text": "https://relaydesk.198-251-72-41.nip.io/"}}
    ]
}
    ]
  }
  </script>
</head>
<body>

HTML;

// Extract header from skeleton (from skip-link through </header>)
if (!preg_match('/(<a class="skip-link".*?<\/header>)/s', $skel, $hm)) {
    fwrite(STDERR, "Could not extract header\n");
    exit(1);
}
$header = $hm[1];
$header = patchNavFooter($header, $megaCard, $footerLi, $markerAccent, $sslFooter);

if (!preg_match('/(<footer class="footer">.*<\/html>)/s', $skel, $fm)) {
    fwrite(STDERR, "Could not extract footer\n");
    exit(1);
}
$footer = $fm[1];
$footer = patchNavFooter($footer, $megaCard, $footerLi, $markerAccent, $sslFooter);

$productPage = $headStart . $header . "\n\n" . $productMain . $relatedBand . $footer;
file_put_contents($root . '/relaydesk.html', $productPage);
echo "Wrote relaydesk.html\n";

$pricingHead = str_replace(
    [
        'RelayDesk — Free Encrypted Remote Screen Sharing | CraniumIT',
        'https://craniumit.com/relaydesk.html',
        '"name": "RelayDesk",
    "description": "Free encrypted remote screen sharing with room codes, host approval, and optional quantum-safe encryption."',
        '"url": "https://craniumit.com/relaydesk.html",
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD",
        "url": "https://craniumit.com/relaydesk-pricing.html"
    }',
    ],
    [
        'RelayDesk Pricing — Free Forever for Everyone | CraniumIT',
        'https://craniumit.com/relaydesk-pricing.html',
        '"name": "RelayDesk",
    "description": "RelayDesk public service pricing: free forever for everyone."',
        '"url": "https://craniumit.com/relaydesk-pricing.html",
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD",
        "url": "https://craniumit.com/relaydesk-pricing.html"
    }',
    ],
    $headStart
);
// Fix breadcrumb in pricing JSON-LD
$pricingHead = str_replace(
    '"name": "Products", "item": "https://craniumit.com/products.html"},
        {"@type": "ListItem", "position": 3, "name": "RelayDesk", "item": "https://craniumit.com/relaydesk.html"}',
    '"name": "RelayDesk", "item": "https://craniumit.com/relaydesk.html"},
        {"@type": "ListItem", "position": 3, "name": "Pricing", "item": "https://craniumit.com/relaydesk-pricing.html"}',
    $pricingHead
);
$pricingHead = str_replace(
    'content="RelayDesk is free encrypted remote screen sharing with a 9-digit room code and host approval. Peer-to-peer WebRTC, optional quantum-safe layer, chat, files, voice and local recordings. No account required."',
    'content="RelayDesk pricing: free forever for everyone. No tiers, no signup. Open the encrypted screen-sharing app or contact CraniumIT for private deployment."',
    $pricingHead
);

$pricingPage = $pricingHead . $header . "\n\n" . $pricingMain . $relatedBand . $footer;
file_put_contents($root . '/relaydesk-pricing.html', $pricingPage);
echo "Wrote relaydesk-pricing.html\n";

// Patch all HTML pages nav/footer
$count = 0;
foreach (glob($root . '/*.html') as $file) {
    $html = file_get_contents($file);
    $next = patchNavFooter($html, $megaCard, $footerLi, $markerAccent, $sslFooter);
    if ($next !== $html) {
        file_put_contents($file, $next);
        $count++;
        echo "Patched nav/footer: " . basename($file) . "\n";
    }
}

// Patch snippets
foreach (['partials/header.snippet.html', 'partials/footer.snippet.html'] as $rel) {
    $path = $root . '/' . $rel;
    if (!is_file($path)) {
        continue;
    }
    $html = file_get_contents($path);
    $next = patchNavFooter($html, $megaCard, $footerLi, $markerAccent, $sslFooter);
    if ($next !== $html) {
        file_put_contents($path, $next);
        echo "Patched snippet: $rel\n";
    }
}

echo "Done. Patched $count HTML files.\n";
