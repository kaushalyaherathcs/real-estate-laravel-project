<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Real Estate') }} - Property listings in Sri Lanka</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg: #070d1a;
      --panel: rgba(255, 255, 255, 0.045);
      --line: rgba(255, 255, 255, 0.11);
      --text: #f5f3ee;
      --soft: #c3c6ce;
      --mute: #8a90a0;
      --gold: #c9a46a;
      --gold-dark: #a9844d;
      --serif: 'Cormorant Garamond', Georgia, serif;
      --sans: 'Inter', system-ui, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background: radial-gradient(circle at 0% 80%, rgba(201, 164, 106, 0.16), transparent 35%), var(--bg);
      color: var(--text);
      font-family: var(--sans);
      font-size: 15px;
      line-height: 1.6;
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    img {
      display: block;
      max-width: 100%;
    }

    ul {
      list-style: none;
    }

    h1,
    h2,
    h3 {
      font-family: var(--serif);
      font-weight: 500;
      line-height: 1.15;
    }

    .wrap {
      width: min(1180px, 100% - 48px);
      margin-inline: auto;
    }

    .eyebrow {
      color: var(--gold);
      font-size: 0.72rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .gold {
      color: var(--gold);
    }

    /* Buttons */
    .pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      height: 44px;
      padding: 0 22px;
      border-radius: 999px;
      border: 1px solid transparent;
      font: 500 0.85rem var(--sans);
      cursor: pointer;
      transition: filter .2s, border-color .2s;
    }

    .pill--gold {
      background: linear-gradient(135deg, var(--gold), var(--gold-dark));
      color: #fff;
    }

    .pill--gold:hover {
      filter: brightness(1.12);
    }

    .pill--line {
      border-color: var(--line);
      color: var(--text);
      background: rgba(0, 0, 0, 0.2);
    }

    .pill--line:hover {
      border-color: var(--gold);
    }

    .is-disabled {
      opacity: .35;
      pointer-events: none;
    }

    /* Top bar (sits over the hero) */
    .topbar {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      z-index: 10;
    }

    .topbar .wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      padding: 22px 0;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-family: var(--serif);
      font-size: 1.5rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .brand b {
      color: var(--gold);
      border-inline: 2px solid var(--gold);
      padding: 0 6px;
      font-weight: 500;
      line-height: 1.3;
    }

    .nav {
      display: flex;
      gap: 32px;
      font-size: 0.85rem;
    }

    .nav a:hover {
      color: var(--gold);
    }

    .actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Hero */
    .hero {
      position: relative;
      min-height: 700px;
      display: flex;
      align-items: center;
      padding: 120px 0 80px;
      background-size: cover;
      background-position: center;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(to top, var(--bg) 2%, transparent 40%),
        linear-gradient(90deg, rgba(7, 13, 26, 0.95) 15%, rgba(7, 13, 26, 0.55) 55%, rgba(7, 13, 26, 0.2));
    }

    .hero .wrap {
      position: relative;
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 40px;
      align-items: center;
    }

    .hero h1 {
      font-size: clamp(3rem, 2rem + 4vw, 5.2rem);
      line-height: 1.02;
      margin: 14px 0 20px;
    }

    .hero h1 span {
      display: block;
    }

    .lead {
      color: var(--soft);
      max-width: 40ch;
    }

    .cta {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 30px;
    }

    /* Frosted glass card */
    .glass {
      background: rgba(255, 255, 255, 0.09);
      border: 1px solid var(--line);
      border-radius: 16px;
      -webkit-backdrop-filter: blur(16px);
      backdrop-filter: blur(16px);
    }

    .feature-card {
      padding: 22px;
    }

    .feature-card img {
      width: 100%;
      aspect-ratio: 16 / 10;
      object-fit: cover;
      border-radius: 10px;
      margin: 12px 0;
    }

    .feature-card h3 {
      font-size: 1.6rem;
      text-transform: uppercase;
    }

    .feature-card .price {
      border-top: 1px solid var(--line);
      margin-top: 14px;
      padding-top: 14px;
      font-size: 1.25rem;
    }

    /* Sections */
    .section {
      padding: 50px 0 0;
      scroll-margin-top: 20px;
    }

    .section h2 {
      font-size: clamp(2rem, 1.5rem + 1.6vw, 2.7rem);
    }

    .section h2 span {
      display: block;
    }

    .head {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 20px;
      flex-wrap: wrap;
    }

    .link {
      color: var(--gold);
      font-size: 0.85rem;
    }

    /* Property cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 14px;
      margin-top: 24px;
    }

    .card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      transition: transform .25s, border-color .25s;
    }

    .card:hover {
      transform: translateY(-4px);
      border-color: var(--gold);
    }

    .card__img {
      position: relative;
      aspect-ratio: 5 / 4;
      overflow: hidden;
    }

    .card__img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .6s;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .tag {
      position: absolute;
      top: 10px;
      left: 10px;
      z-index: 1;
      background: rgba(7, 13, 26, 0.75);
      border-radius: 4px;
      padding: 2px 9px;
      font-size: 0.62rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    .card__body {
      padding: 14px 14px 16px;
    }

    .card__body h3 {
      font-family: var(--sans);
      font-size: 0.98rem;
    }

    .loc {
      color: var(--soft);
      font-size: 0.78rem;
      margin-top: 4px;
    }

    .specs {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-top: 14px;
      font-size: 0.82rem;
    }

    .specs small {
      display: block;
      color: var(--mute);
      font-size: 0.68rem;
    }

    .card__price {
      border-top: 1px solid var(--line);
      margin-top: 14px;
      padding-top: 12px;
      font-size: 1.05rem;
    }

    .contact-info {
      color: var(--mute);
      font-size: 0.75rem;
      margin-top: 6px;
    }

    .empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 48px;
      color: var(--mute);
      border: 1px dashed var(--line);
      border-radius: 12px;
    }

    .pager {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
      margin-top: 28px;
      color: var(--soft);
      font-size: 0.85rem;
    }

    /* Feature boxes */
    .boxes {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
    }

    .box {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 20px 14px;
    }

    .box i {
      font-style: normal;
      color: var(--gold);
      font-family: var(--serif);
      font-size: 1.6rem;
    }

    .box h3 {
      font-size: 1.15rem;
      margin: 8px 0;
    }

    .box p {
      color: var(--soft);
      font-size: 0.82rem;
    }

    .contact p {
      color: var(--soft);
      margin-top: 10px;
    }

    .footer {
      margin-top: 70px;
      border-top: 1px solid var(--line);
      padding: 24px 0 36px;
      color: var(--mute);
      font-size: 0.8rem;
    }

    .footer .wrap {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }

    @media (max-width: 900px) {
      .nav {
        display: none;
      }

      .hero .wrap {
        grid-template-columns: 1fr;
      }

      .boxes {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 520px) {
      .boxes {
        grid-template-columns: 1fr;
      }

      .brand span {
        display: none;
      }
    }
  </style>
</head>

<body>

  @php
  $heroImage = file_exists(public_path('images/hero.jpg'))
  ? asset('images/hero.jpg')
  : ($featured ? asset('storage/' . $featured->property_image) : null);
  @endphp

  {{-- ============ Top bar ============ --}}
  <header class="topbar">
    <div class="wrap">
      <a class="brand" href="#home">
        <b>{{ mb_substr(config('app.name', 'Real Estate'), 0, 1) }}</b>
        <span>{{ config('app.name', 'Real Estate') }}</span>
      </a>

      <nav class="nav" aria-label="Main">
        <a href="#home">Home</a>
        <a href="#listings">Properties</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
      </nav>

      <div class="actions">
        @auth
        <a class="pill pill--line" href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="pill pill--gold">Log out</button>
        </form>
        @else
        <a class="pill pill--line" href="{{ route('login') }}">Log in</a>
        <a class="pill pill--gold" href="{{ route('register') }}">Register</a>
        @endauth
      </div>
    </div>
  </header>

  {{-- ============ Hero ============ --}}
  <section class="hero" id="home" @if ($heroImage) style="background-image: url('{{ $heroImage }}')" @endif>
    <div class="wrap">
      <div>
        <span class="eyebrow">Property listings in Sri Lanka</span>
        <h1><span>Find the place.</span><span class="gold">Get the keys.</span></h1>
        <p class="lead">Listings published by owners and agents. Browse what is available, or register and publish your own.</p>
        <div class="cta">
          <a class="pill pill--gold" href="#listings">Explore properties</a>
          <a class="pill pill--line" href="{{ route('dashboard') }}">Create a listing</a>
        </div>
      </div>

      @if ($featured)
      <aside class="glass feature-card">
        <span class="eyebrow">Latest listing</span>
        <img src="{{ asset('storage/' . $featured->property_image) }}" alt="{{ $featured->title }}">
        <h3>{{ $featured->title }}</h3>
        <p class="loc">&#9906; {{ $featured->location }}</p>
        <p class="price">LKR {{ number_format($featured->price) }}</p>
        <a class="link" href="#listings">View listings</a>
      </aside>
      @endif
    </div>
  </section>

  {{-- ============ Listings ============ --}}
  <section class="section" id="listings">
    <div class="wrap">
      <div class="head">
        <div>
          <span class="eyebrow">Featured properties</span>
          <h2><span>Homes worth seeing.</span><span class="gold">Spaces to grow into.</span></h2>
        </div>
        @auth
        <a class="link" href="{{ route('properties.index') }}">View all properties</a>
        @else
        <a class="link" href="{{ route('login') }}">Log in to see contact details</a>
        @endauth
      </div>

      <div class="cards">
        @forelse ($properties as $property)
        <article class="card">
          <div class="card__img">
            <span class="tag">{{ $property->created_at->format('d M Y') }}</span>
            <img src="{{ asset('storage/' . $property->property_image) }}" alt="{{ $property->title }}" loading="lazy">
          </div>
          <div class="card__body">
            <h3>{{ $property->title }}</h3>
            <p class="loc">&#9906; {{ $property->location }}</p>

            {{-- Shows only if you add these columns to your table --}}
            @if (!empty($property->bedrooms) || !empty($property->bathrooms) || !empty($property->area))
            <div class="specs">
              @if (!empty($property->bedrooms))<div>{{ $property->bedrooms }}<small>Beds</small></div>@endif
              @if (!empty($property->bathrooms))<div>{{ $property->bathrooms }}<small>Baths</small></div>@endif
              @if (!empty($property->area))<div>{{ number_format($property->area) }}<small>Sq Ft</small></div>@endif
            </div>
            @endif

            <p class="card__price">LKR {{ number_format($property->price) }}</p>

            @auth
            <p class="contact-info">{{ $property->user->name }} &middot; {{ $property->contact_number }}</p>
            @endauth
          </div>
        </article>
        @empty
        <div class="empty">No listings found.</div>
        @endforelse
      </div>

      @if ($properties->hasPages())
      <div class="pager">
        @if ($properties->onFirstPage())
        <span class="pill pill--line is-disabled">&larr; Prev</span>
        @else
        <a class="pill pill--line" href="{{ $properties->previousPageUrl() }}#listings">&larr; Prev</a>
        @endif

        <span>Page {{ $properties->currentPage() }} / {{ $properties->lastPage() }}</span>

        @if ($properties->hasMorePages())
        <a class="pill pill--line" href="{{ $properties->nextPageUrl() }}#listings">Next</a>
        @else
        <span class="pill pill--line is-disabled">Next</span>
        @endif
      </div>
      @endif
    </div>
  </section>

  {{-- ============ About ============ --}}
  <section class="section" id="about">
    <div class="wrap">
      <div class="boxes">
        <div class="box"><i>01</i>
          <h3>Register</h3>
          <p>Create an account with your name, email address and password.</p>
        </div>
        <div class="box"><i>02</i>
          <h3>Publish</h3>
          <p>Add a photo, description, location, price and contact number.</p>
        </div>
        <div class="box"><i>03</i>
          <h3>Manage</h3>
          <p>Edit or delete your own listings from your dashboard.</p>
        </div>
        <div class="box"><i>{{ $listingCount }}</i>
          <h3>Listings</h3>
          <p>Published by our {{ $userCount }} registered members.</p>
        </div>
      </div>
      <p class="lead" style="max-width:70ch; margin-top:24px;">{{ config('app.name', 'This site') }} is a property listing website built for the EEI3347 Web Technology mini project at the Open University of Sri Lanka.</p>
    </div>
  </section>

  {{-- ============ Contact ============ --}}
  <section class="section contact" id="contact">
    <div class="wrap">
      <span class="eyebrow">Contact</span>
      <h2>Get in touch.</h2>
      <p>Email: your-email@example.com<br>Phone: 0000000000</p>
    </div>
  </section>

  <footer class="footer">
    <div class="wrap">
      <span>&copy; {{ date('Y') }} {{ config('app.name', 'Real Estate') }}</span>
      <span>UI built on the Brynvel template (html.design)</span>
    </div>
    
  </footer>
</body>

</html>