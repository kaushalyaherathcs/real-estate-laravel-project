<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name', 'Real Estate') }} - Property listings in Sri Lanka</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@500;600;700;800&family=Schibsted+Grotesk:wght@400;500;600;700&family=Azeret+Mono:wght@400;500;600&display=swap" rel="stylesheet">

{{-- Base tokens, reset and buttons come from the dashboard template --}}
<link rel="stylesheet" href="{{ asset('brynvel/css/tokens.css') }}">

<style>
  /* ---- Flat black, white and orange ---------------------------------- */
  :root {
    --canvas: #08080A;
    --surface: #0F0F12;
    --surface-2: #141418;
    --surface-3: #1C1C21;
    --hairline: #26262C;
    --fg: #F2F2F0;
    --fg-soft: #B4B4B8;
    --fg-mute: #7C7C84;
    --fg-faint: #4E4E56;
    --accent: #FF6A1A;
    --accent-soft: #FF8A4D;
    --accent-deep: #D9500A;
    --accent-wash: rgba(255, 106, 26, 0.12);
    --accent-line: rgba(255, 106, 26, 0.38);
    --on-accent: #0A0A0A;
  }

  html { scroll-behavior: smooth; scroll-padding-top: 76px; }
  body { overflow-x: hidden; }
  .wrap { width: min(1180px, 100% - 48px); margin-inline: auto; }

  /* ---- Top bar --------------------------------------------------------- */
  .topbar {
    position: sticky; top: 0; z-index: 30;
    background: rgba(8, 8, 10, 0.82);
    -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--hairline);
  }
  .topbar__in { height: 64px; display: flex; align-items: center; gap: 28px; }
  .brand { display: flex; align-items: center; gap: 10px; font-family: var(--font-display); font-weight: 800; font-size: 1.15rem; letter-spacing: -0.02em; }
  .brand__mark { display: inline-flex; align-items: flex-end; gap: 3px; height: 18px; }
  .brand__mark i { display: block; width: 4px; background: var(--accent); border-radius: 1px; }
  .brand__mark i:nth-child(1) { height: 9px; }
  .brand__mark i:nth-child(2) { height: 18px; }
  .brand__mark i:nth-child(3) { height: 13px; }
  .nav { display: flex; gap: 4px; margin-left: 6px; }
  .nav a {
    font-family: var(--font-mono); font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--fg-mute); padding: 8px 10px; border-radius: 6px; transition: color .15s, background .15s;
  }
  .nav a:hover { color: var(--fg); background: var(--surface-3); }
  .topbar__actions { margin-left: auto; display: flex; align-items: center; gap: 8px; }
  .topbar__actions form { margin: 0; }

  /* ---- Hero ------------------------------------------------------------ */
  .hero { position: relative; overflow: hidden; padding: 88px 0 80px; border-bottom: 1px solid var(--hairline); }
  .hero::before {
    content: ""; position: absolute; inset: 0; opacity: 0.35;
    background-image:
      linear-gradient(var(--hairline) 1px, transparent 1px),
      linear-gradient(90deg, var(--hairline) 1px, transparent 1px);
    background-size: 56px 56px;
    -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 30%, transparent 75%);
            mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 30%, transparent 75%);
  }
  .hero::after {
    content: ""; position: absolute; width: 640px; height: 640px; right: -180px; top: -240px; pointer-events: none;
    background: radial-gradient(circle, rgba(255, 106, 26, 0.20), transparent 65%);
  }
  .hero__grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 64px; align-items: center; }

  .status {
    display: inline-flex; align-items: center; gap: 10px;
    font-family: var(--font-mono); font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--fg-soft); border: 1px solid var(--hairline); padding: 7px 14px; border-radius: 999px;
    background: rgba(255, 255, 255, 0.02);
  }
  .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); animation: ping 2s infinite; }
  @keyframes ping {
    0% { box-shadow: 0 0 0 0 rgba(255, 106, 26, 0.6); }
    70% { box-shadow: 0 0 0 9px rgba(255, 106, 26, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 106, 26, 0); }
  }
  .hero h1 { font-size: clamp(2.8rem, 2rem + 4.2vw, 5rem); line-height: 1.02; letter-spacing: -0.035em; font-weight: 800; margin: 24px 0 20px; }
  .hero h1 em { font-style: normal; color: var(--accent); }
  .lead { color: var(--fg-soft); font-size: 1.08rem; max-width: 52ch; }
  .cta { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px; }
  .btn--lg { height: 46px; padding: 0 22px; font-size: 0.95rem; }
  .readout { display: flex; flex-wrap: wrap; gap: 32px; margin-top: 44px; }
  .readout div { border-left: 2px solid var(--accent-line); padding-left: 14px; }
  .readout b { display: block; font-family: var(--font-mono); font-size: 1.6rem; font-weight: 500; line-height: 1.2; }
  .readout span { font-family: var(--font-mono); font-size: 0.66rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--fg-mute); }

  /* HUD corner brackets */
  .brackets { position: relative; }
  .brackets::before {
    content: ""; position: absolute; inset: -1px; pointer-events: none; z-index: 3;
    background:
      linear-gradient(var(--accent), var(--accent)) top left / 16px 2px no-repeat,
      linear-gradient(var(--accent), var(--accent)) top left / 2px 16px no-repeat,
      linear-gradient(var(--accent), var(--accent)) top right / 16px 2px no-repeat,
      linear-gradient(var(--accent), var(--accent)) top right / 2px 16px no-repeat,
      linear-gradient(var(--accent), var(--accent)) bottom left / 16px 2px no-repeat,
      linear-gradient(var(--accent), var(--accent)) bottom left / 2px 16px no-repeat,
      linear-gradient(var(--accent), var(--accent)) bottom right / 16px 2px no-repeat,
      linear-gradient(var(--accent), var(--accent)) bottom right / 2px 16px no-repeat;
  }
  .hud { background: var(--surface); border: 1px solid var(--hairline); padding: 14px; }
  .hud__bar { display: flex; justify-content: space-between; margin-bottom: 12px; }
  .hud__img { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: var(--surface-3); }
  .hud__img img { width: 100%; height: 100%; object-fit: cover; }
  .hud__img::after {
    content: ""; position: absolute; inset: 0; pointer-events: none;
    background: repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.18) 0 1px, transparent 1px 3px);
  }
  .hud__meta { padding-top: 14px; display: grid; gap: 4px; }
  .hud__meta h3 { font-size: 1.2rem; }
  .hud__price { font-family: var(--font-mono); color: var(--accent); font-size: 1.1rem; margin-top: 4px; }
  .hud--empty { min-height: 260px; display: grid; align-content: center; gap: 10px; text-align: left; }

  /* ---- Sections -------------------------------------------------------- */
  .section { padding: 88px 0; border-bottom: 1px solid var(--hairline); }
  .eyebrow { font-family: var(--font-mono); font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); }
  .section h2 { font-size: clamp(1.8rem, 1.4rem + 1.6vw, 2.6rem); letter-spacing: -0.03em; margin: 10px 0; }
  .sub { color: var(--fg-mute); max-width: 56ch; }
  .section__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; }

  .cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 20px; margin-top: 38px; }
  .card { position: relative; background: var(--surface); border: 1px solid var(--hairline); border-radius: 6px; overflow: hidden; transition: border-color .2s, transform .2s; }
  .card:hover { border-color: var(--accent-line); transform: translateY(-3px); }
  .card__img { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--surface-3); }
  .card__img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s var(--ease); }
  .card:hover .card__img img { transform: scale(1.05); }
  .card__img::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top, rgba(8, 8, 10, 0.88), transparent 55%); }
  .price { position: absolute; left: 14px; bottom: 12px; z-index: 2; font-family: var(--font-mono); color: var(--accent); font-size: 1rem; font-weight: 500; }
  .card__body { padding: 16px 18px 18px; display: grid; gap: 6px; }
  .card__body h3 { font-size: 1.08rem; }
  .loc { display: flex; align-items: center; gap: 6px; color: var(--fg-mute); font-size: 0.85rem; }
  .loc svg { width: 14px; height: 14px; flex: none; }
  .card__meta { margin-top: 8px; padding-top: 10px; border-top: 1px dashed var(--hairline); display: grid; gap: 4px; font-family: var(--font-mono); font-size: 0.72rem; color: var(--fg-soft); }
  .empty { grid-column: 1 / -1; padding: 48px 20px; text-align: center; border: 1px dashed var(--hairline); border-radius: 6px; color: var(--fg-mute); }

  .pager { display: flex; align-items: center; justify-content: center; gap: 16px; margin-top: 36px; }
  .pager .label { color: var(--fg-soft); }
  .is-disabled { opacity: 0.35; pointer-events: none; }

  .about__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }
  .about__grid p { color: var(--fg-soft); margin-top: 14px; max-width: 54ch; }
  .steps { display: grid; gap: 14px; }
  .steps li { display: grid; grid-template-columns: 56px 1fr; gap: 16px; align-items: start; padding: 18px; background: var(--surface); border: 1px solid var(--hairline); border-radius: 6px; }
  .steps .num { font-size: 1.5rem; color: var(--accent); }
  .steps h3 { font-size: 1.05rem; margin-bottom: 2px; }
  .steps p { margin: 0; color: var(--fg-mute); font-size: 0.9rem; }

  .contact__box { margin-top: 28px; display: grid; gap: 10px; max-width: 420px; }
  .contact__row { display: flex; gap: 16px; align-items: baseline; padding: 12px 0; border-bottom: 1px solid var(--hairline); }
  .contact__row .label { width: 70px; flex: none; }

  .footer { padding: 28px 0 40px; color: var(--fg-mute); font-size: 0.8rem; }
  .footer__in { display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
  .footer a:hover { color: var(--fg); }

  /* ---- Reveal on scroll ------------------------------------------------ */
  .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s var(--ease), transform .6s var(--ease); }
  .reveal.in { opacity: 1; transform: none; }
  @media (prefers-reduced-motion: reduce) {
    .reveal { opacity: 1; transform: none; transition: none; }
    .dot { animation: none; }
  }

  @media (max-width: 900px) {
    .hero { padding: 56px 0 56px; }
    .hero__grid, .about__grid { grid-template-columns: 1fr; gap: 40px; }
    .nav { display: none; }
    .section { padding: 60px 0; }
  }
</style>
<noscript><style>.reveal { opacity: 1; transform: none; }</style></noscript>
</head>
<body>

{{-- ============ Top bar ============ --}}
<header class="topbar">
  <div class="wrap topbar__in">
    <a class="brand" href="#home" aria-label="{{ config('app.name', 'Real Estate') }} home">
      <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
      {{ config('app.name', 'Real Estate') }}
    </a>

    <nav class="nav" aria-label="Main">
      <a href="#home">Home</a>
      <a href="#listings">Listings</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>

    <div class="topbar__actions">
      @auth
        <a class="btn btn--ghost btn--sm" href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn--primary btn--sm">Log out</button>
        </form>
      @else
        <a class="btn btn--ghost btn--sm" href="{{ route('login') }}">Log in</a>
        <a class="btn btn--primary btn--sm" href="{{ route('register') }}">Register</a>
      @endauth
    </div>
  </div>
</header>

{{-- ============ Hero ============ --}}
<section class="hero" id="home">
  <div class="wrap hero__grid">

    <div class="reveal">
      <span class="status"><span class="dot"></span> Index online // Sri Lanka</span>

      <h1>Find the place.<br>Get the <em>keys.</em></h1>

      <p class="lead">Property listings across Sri Lanka, published by owners and agents. Browse what is available, or register and publish your own.</p>

      <div class="cta">
        <a class="btn btn--primary btn--lg" href="#listings">Browse listings</a>
        <a class="btn btn--ghost btn--lg" href="{{ route('dashboard') }}">Create a listing</a>
      </div>

      <div class="readout">
        <div><b>{{ str_pad($listingCount, 2, '0', STR_PAD_LEFT) }}</b><span>Listings indexed</span></div>
        <div><b>{{ str_pad($userCount, 2, '0', STR_PAD_LEFT) }}</b><span>Members</span></div>
      </div>
    </div>

    <div class="reveal">
      @if ($featured)
        <div class="hud brackets">
          <div class="hud__bar">
            <span class="label">// Latest entry</span>
            <span class="label">{{ $featured->created_at->format('Y-m-d') }}</span>
          </div>
          <div class="hud__img">
            <img src="{{ asset('storage/' . $featured->property_image) }}" alt="{{ $featured->title }}">
          </div>
          <div class="hud__meta">
            <h3>{{ $featured->title }}</h3>
            <p class="label">{{ $featured->location }}</p>
            <p class="hud__price">LKR {{ number_format($featured->price) }}</p>
          </div>
        </div>
      @else
        <div class="hud hud--empty brackets">
          <span class="label">// No entries yet</span>
          <h3>Be the first to publish a listing.</h3>
          <p class="muted">Register, then use the dashboard to add a property.</p>
        </div>
      @endif
    </div>

  </div>
</section>

{{-- ============ Listings ============ --}}
<section class="section" id="listings">
  <div class="wrap">
    <div class="section__head reveal">
      <div>
        <span class="eyebrow">// Listings</span>
        <h2>All listings</h2>
        <p class="sub">Properties published on the site. Log in to see publisher names and contact numbers.</p>
      </div>
      @auth
        <a class="btn btn--ghost" href="{{ route('properties.index') }}">Open the full listings page</a>
      @endauth
    </div>

    <div class="cards">
      @forelse ($properties as $property)
        <article class="card reveal">
          <div class="card__img">
            <img src="{{ asset('storage/' . $property->property_image) }}" alt="{{ $property->title }}" loading="lazy">
            <span class="price">LKR {{ number_format($property->price) }}</span>
          </div>
          <div class="card__body">
            <h3>{{ $property->title }}</h3>
            <p class="loc">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
              {{ $property->location }}
            </p>
            @auth
              <div class="card__meta">
                <span>CONTACT: {{ $property->contact_number }}</span>
                <span>LISTED BY: {{ $property->user->name }}</span>
              </div>
            @endauth
          </div>
        </article>
      @empty
        <div class="empty">No listings have been published yet.</div>
      @endforelse
    </div>

    @if ($properties->hasPages())
      <div class="pager">
        @if ($properties->onFirstPage())
          <span class="btn btn--ghost is-disabled">Prev</span>
        @else
          <a class="btn btn--ghost" href="{{ $properties->previousPageUrl() }}#listings">Prev</a>
        @endif

        <span class="label">Page {{ $properties->currentPage() }} / {{ $properties->lastPage() }}</span>

        @if ($properties->hasMorePages())
          <a class="btn btn--ghost" href="{{ $properties->nextPageUrl() }}#listings">Next</a>
        @else
          <span class="btn btn--ghost is-disabled">Next</span>
        @endif
      </div>
    @endif

    <div style="text-align:center; margin-top:40px;">
      <a class="btn btn--primary btn--lg" href="{{ route('dashboard') }}">Create a listing</a>
    </div>
  </div>
</section>

{{-- ============ About ============ --}}
<section class="section" id="about">
  <div class="wrap about__grid">
    <div class="reveal">
      <span class="eyebrow">// About</span>
      <h2>Built for owners and buyers.</h2>
      <p>{{ config('app.name', 'This site') }} is a property listing website built for the EEI3347 Web Technology mini project at the Open University of Sri Lanka. Registered users publish advertisements, browse listings from other users and manage only their own listings.</p>
    </div>

    <ol class="steps reveal">
      <li><span class="num">01</span><div><h3>Register</h3><p>Create an account with your name, email address and password.</p></div></li>
      <li><span class="num">02</span><div><h3>Publish</h3><p>Add a listing with a photo, description, location, price and contact number.</p></div></li>
      <li><span class="num">03</span><div><h3>Manage</h3><p>Edit or delete your own listings from your dashboard at any time.</p></div></li>
    </ol>
  </div>
</section>

{{-- ============ Contact ============ --}}
<section class="section" id="contact">
  <div class="wrap reveal">
    <span class="eyebrow">// Contact</span>
    <h2>Get in touch.</h2>
    <div class="contact__box">
      <div class="contact__row"><span class="label">Email</span><span>your-email@example.com</span></div>
      <div class="contact__row"><span class="label">Phone</span><span>0000000000</span></div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="wrap footer__in">
    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Real Estate') }}</span>
    <span>UI built on the Brynvel template (html.design)</span>
  </div>
</footer>

<script>
  /* Fade sections in as they scroll into view. */
  (function () {
    var els = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
    if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    els.forEach(function (e) { io.observe(e); });
  })();
</script>
</body>
</html>