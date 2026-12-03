<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Real Estate') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name', 'Real Estate') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('properties.index') }}">Browse Listings</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>

                @auth
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('dashboard') }}">My Listings</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">Log out</button>
                    </form>
                @else
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('login') }}">Log in</a>
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <header class="bg-dark text-white text-center py-5">
        <div class="container py-4">
            <h1 class="display-5 fw-bold">Find your next property in Sri Lanka</h1>
            <p class="lead">Browse listings from owners and agents, or publish your own.</p>
            <a href="{{ route('properties.index') }}" class="btn btn-light btn-lg">Browse Listings</a>
        </div>
    </header>

    {{-- Latest listings --}}
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Latest Listings</h2>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse ($properties as $property)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('storage/' . $property->property_image) }}"
                                 class="card-img-top" alt="{{ $property->title }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $property->title }}</h5>
                                <p class="card-text text-muted mb-1">{{ $property->location }}</p>
                                <p class="fw-bold mb-0">LKR {{ number_format($property->price) }}</p>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="{{ route('properties.index') }}" class="btn btn-outline-dark btn-sm">View details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No listings have been published yet.</p>
                @endforelse
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('properties.index') }}" class="btn btn-dark">View all listings</a>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="bg-light py-5">
        <div class="container">
            <h2>About Us</h2>
            <p>Write two or three sentences about your site and who it's for.</p>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-5">
        <div class="container">
            <h2>Contact</h2>
            <p class="mb-1">Email: your-email@example.com</p>
            <p>Phone: 0000000000</p>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-3">
        <small>&copy; {{ date('Y') }} {{ config('app.name', 'Real Estate') }}</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>