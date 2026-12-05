<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - {{ config('app.name', 'Real Estate') }}</title>

    <script>
        /* Apply the saved theme before paint so it never flashes. */
        (function() {
            try {
                var t = localStorage.getItem('brynvel-theme');
                if (t) document.documentElement.dataset.theme = t;
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@500;600;700;800&family=Schibsted+Grotesk:wght@400;500;600;700&family=Azeret+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('brynvel/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('brynvel/css/shell.css') }}">
    <link rel="stylesheet" href="{{ asset('brynvel/css/ui.css') }}">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px;
        }

        .thumb {
            width: 64px;
            height: 44px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-grid {
            display: grid;
            gap: var(--s-4);
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-grid .full {
            grid-column: 1 / -1;
        }

        .err {
            color: var(--err);
            font-size: var(--text-xs);
        }

        .page>*+* {
            margin-top: var(--s-5);
        }

        @media (max-width: 900px) {
            .grid--3 {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="app" data-rail="expanded" data-mobilenav="closed">

        {{-- Left rail --}}
        <aside class="rail">
            <div class="rail__head">
                <a class="brand" href="{{ route('home') }}" aria-label="Go to the home page">
                    <span class="brand__mark" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="brand__word">{{ config('app.name', 'Real Estate') }}</span>
                </a>
            </div>

            <nav class="rail__scroll" aria-label="Main">
                <div class="navgroup">
                    <p class="navgroup__title">Dashboard</p>
                    <a class="navlink" href="#overview" aria-current="page">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="9" rx="1.5" />
                            <rect x="14" y="3" width="7" height="5" rx="1.5" />
                            <rect x="14" y="12" width="7" height="9" rx="1.5" />
                            <rect x="3" y="16" width="7" height="5" rx="1.5" />
                        </svg>
                        <span>Overview</span>
                    </a>
                    <a class="navlink" href="#my-listings">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13" />
                            <path d="M3 6h.01M3 12h.01M3 18h.01" />
                        </svg>
                        <span>My Listings</span>
                    </a>
                    <a class="navlink" href="#add-listing">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Add Listing</span>
                    </a>
                </div>

                <div class="navgroup">
                    <p class="navgroup__title">Site</p>
                    <a class="navlink" href="{{ route('home') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 11l9-8 9 8" />
                            <path d="M5 10v10h14V10" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <!-- <a class="navlink" href="{{ route('properties.index') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        <span>Browse Listings</span>
                    </a> -->
                </div>
            </nav>

            <div class="rail__foot">
                <div class="userchip">
                    <span class="avatar avatar--sm" style="display:grid; place-items:center; background:var(--accent-wash); color:var(--accent); font-weight:600; font-size:12px;">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="userchip__meta">
                        <span class="userchip__name">{{ auth()->user()->name }}</span>
                        <span class="userchip__sub">{{ auth()->user()->email }}</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--ghost btn--sm" style="width:100%;">Log out</button>
                </form>
            </div>
        </aside>

        <div class="railscrim" aria-hidden="true"></div>

        {{-- Main --}}
        <div class="main">

            <header class="cmdbar">
                <button class="btn btn--icon railtoggle" type="button" data-action="toggle-rail" aria-label="Toggle navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <path d="M9 4v16" />
                        <path d="m14 10-2 2 2 2" />
                    </svg>
                </button>

                <nav class="crumbs" aria-label="Breadcrumb">
                    <span>{{ config('app.name', 'Real Estate') }}</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="m9 6 6 6-6 6" />
                    </svg>
                    <b>Dashboard</b>
                </nav>

                <span class="cmdbar__spacer"></span>

                <button class="btn btn--icon" type="button" data-action="toggle-theme" aria-label="Switch theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4" />
                    </svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:none" aria-hidden="true">
                        <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z" />
                    </svg>
                </button>
            </header>

            <main class="page">

                <div class="pagehead">
                    <div class="pagehead__title">
                        <h1>Overview</h1>
                        <p class="pagehead__sub">Your property listings at a glance.</p>
                    </div>
                    <div class="pagehead__actions">
                        <a class="btn btn--primary" href="#add-listing">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Add listing
                        </a>
                    </div>
                </div>

                @if (session('success'))
                <div class="panel panel--pad-sm" style="border-color: var(--ok); color: var(--ok);">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                <div class="panel panel--pad-sm" style="border-color: var(--err); color: var(--err);">
                    Some fields need attention.
                    <a href="#add-listing" style="text-decoration: underline;">Go to the Add Listing form</a>
                </div>
                @endif

                {{-- Overview --}}
                <section id="overview" class="grid grid--3" aria-label="Overview">
                    <article class="stat">
                        <div class="stat__top"><span class="label">My listings</span></div>
                        <p class="stat__value">{{ $listingCount }}</p>
                        <div class="stat__foot"><span class="muted" style="font-size:var(--text-xs)">published by you</span></div>
                    </article>

                    <article class="stat">
                        <div class="stat__top"><span class="label">Total listed value</span></div>
                        <p class="stat__value">LKR {{ number_format($totalValue) }}</p>
                        <div class="stat__foot"><span class="muted" style="font-size:var(--text-xs)">sum of your listing prices</span></div>
                    </article>

                    <article class="stat">
                        <div class="stat__top"><span class="label">Latest listing</span></div>
                        <p class="stat__value">{{ $latest ? $latest->format('Y-m-d') : '-' }}</p>
                        <div class="stat__foot"><span class="muted" style="font-size:var(--text-xs)">date of your newest listing</span></div>
                    </article>
                </section>

                {{-- My Listings --}}
                <section id="my-listings" class="panel panel--flush" aria-labelledby="ml-title">
                    <div class="panel__head">
                        <h2 id="ml-title">My Listings</h2>
                        <span class="muted" style="font-size:var(--text-xs)">{{ $listingCount }} total</span>
                    </div>
                    <div class="tablewrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Location</th>
                                    <th class="col-right">Price (LKR)</th>
                                    <th>Listed</th>
                                    <th class="col-tight"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($properties as $property)
                                <tr>
                                    <td><img class="thumb" src="{{ asset('storage/' . $property->property_image) }}" alt="{{ $property->title }}"></td>
                                    <td>{{ $property->title }}</td>
                                    <td>{{ $property->location }}</td>
                                    <td class="col-right num">{{ number_format($property->price) }}</td>
                                    <td class="muted">{{ $property->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="row-actions">
                                            <a class="btn btn--ghost btn--sm" href="{{ route('properties.edit', $property) }}">Edit</a>
                                            <form action="{{ route('properties.destroy', $property) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this listing?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="muted">You have no listings yet. Use the form below to add one.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Add Listing --}}
                <section id="add-listing" class="panel" aria-labelledby="add-title">
                    <div class="panel__head">
                        <h2 id="add-title">Add New Listing</h2>
                    </div>

                    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grid">

                            <div class="field full">
                                <label for="title">Property Title</label>
                                <input class="input" id="title" name="title" type="text" value="{{ old('title') }}" required>
                                @error('title')<span class="err">{{ $message }}</span>@enderror
                            </div>

                            <div class="field full">
                                <label for="property_image">Property Image</label>
                                <input class="input" id="property_image" name="property_image" type="file" accept="image/*" required>
                                @error('property_image')<span class="err">{{ $message }}</span>@enderror
                            </div>

                            <div class="field full">
                                <label for="description">Description</label>
                                <textarea class="textarea" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                                @error('description')<span class="err">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label for="location">Location / Address</label>
                                <input class="input" id="location" name="location" type="text" value="{{ old('location') }}" required>
                                @error('location')<span class="err">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label for="price">Price (LKR)</label>
                                <input class="input" id="price" name="price" type="number" step="0.01" max="9999999999.99" value="{{ old('price') }}" required>
                                @error('price')<span class="err">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label for="contact_number">Contact Number</label>
                                <input class="input" id="contact_number" name="contact_number" type="text" value="{{ old('contact_number') }}" required>
                                @error('contact_number')<span class="err">{{ $message }}</span>@enderror
                            </div>

                        </div>

                        <div style="margin-top: var(--s-5);">
                            <button type="submit" class="btn btn--primary">Add Listing</button>
                        </div>
                    </form>
                </section>

            </main>
        </div>
    </div>

    <script src="{{ asset('brynvel/js/app.js') }}"></script>
    <script>
        /* Highlight the sidebar link of the section that is currently in view. */
        (function() {
            var links = Array.prototype.slice.call(document.querySelectorAll('.navlink[href^="#"]'))
                .filter(function(l) {
                    return l.getAttribute('href').length > 1;
                });
            var sections = links.map(function(l) {
                return document.querySelector(l.getAttribute('href'));
            });

            function update() {
                var current = 0;
                sections.forEach(function(s, i) {
                    if (s && s.getBoundingClientRect().top <= 140) current = i;
                });
                if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
                    current = links.length - 1;
                }
                links.forEach(function(l, i) {
                    if (i === current) l.setAttribute('aria-current', 'page');
                    else l.removeAttribute('aria-current');
                });
            }
            window.addEventListener('scroll', update, {
                passive: true
            });
            update();
        })();
    </script>
</body>

</html>