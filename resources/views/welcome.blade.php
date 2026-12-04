<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Real Estate') }}</title>
    <link rel="stylesheet" href="{{ asset('interial/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('interial/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('interial/css/responsive.css') }}">
</head>

<body class="main-layout">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name', 'Real Estate') }}</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('properties.index') }}">Browse Listings</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                @auth
                <a class="btn btn-outline-light btn-sm mr-2" href="{{ route('dashboard') }}">My Listings</a>
                <form method="POST" action="{{ route('logout') }}" class="form-inline">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Log out</button>
                </form>
                @else
                <a class="btn btn-outline-light btn-sm mr-2" href="{{ route('login') }}">Log in</a>
                <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Banner --}}
    <section class="banner_main">
        <div class="container">
            <div class="row d_flex">
                <div class="col-md-12">
                    <div class="text-bg">
                        <h1>Find your next property in Sri Lanka</h1>
                        <p>Browse property listings from owners and agents, or register to publish your own.</p>
                        <a class="read_more" href="{{ route('properties.index') }}">Browse Listings</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats from the database --}}
    <div class="explore">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="explore_box">
                        <h3>Explore listings</h3>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="explore_box"><span>01</span>
                        <h4>{{ $listingCount }} Listings</h4>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="explore_box"><span>02</span>
                        <h4>{{ $userCount }} Members</h4>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="explore_box"><span>03</span>
                        <h4>Publish your own</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Latest listings --}}
    {{-- Listings --}}
    <div class="home" id="listings">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2>Listings</h2>
                        <span>Properties published on the site. Log in to see publisher names and contact numbers.</span>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($properties as $property)
                <div class="col-md-4">
                    <div class="Our_box {{ $loop->index % 3 == 1 ? 'mw' : ($loop->index % 3 == 2 ? 'mm' : '') }}">
                        <figure>
                            <img src="{{ asset('storage/' . $property->property_image) }}"
                                alt="{{ $property->title }}"
                                style="width:100%; height:220px; object-fit:cover;">
                        </figure>
                    </div>
                    <h4 class="weight">{{ $property->title }}</h4>
                    <p class="text-center mb-0">{{ $property->location }}</p>
                    <p class="text-center font-weight-bold">LKR {{ number_format($property->price) }}</p>
                    @auth
                    <p class="text-center mb-0">Contact: {{ $property->contact_number }}</p>
                    <p class="text-center small text-muted">Listed by {{ $property->user->name }}</p>
                    @endauth
                </div>
                @empty
                <div class="col-md-12">
                    <p class="text-center">No listings have been published yet.</p>
                </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $properties->fragment('listings')->links('pagination::bootstrap-4') }}
            </div>

            <div class="text-center mt-4">
                <a class="read_more" href="{{ route('dashboard') }}">Create a listing</a>
            </div>
        </div>
    </div>

    {{-- Call to action --}}
    <div class="find">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2>Find your house <br> without any difficulties</h2>
                        <span>Create an account, publish your property with photos and a contact number, and browse what other owners have listed.</span>
                        <a class="read_more" href="{{ route('register') }}">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- About --}}
    <div class="luxury" id="about">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2>About Us</h2>
                    </div>
                </div>
            </div>
            <div class="row d_flex">
                <div class="col-md-4">
                    <div class="reader">
                        <span>01</span>
                        <p>This website was built for the EEI3347 Web Technology mini project. Registered users can publish property advertisements, browse listings from other users and manage their own listings.</p>
                        <a class="read_more" href="{{ route('properties.index') }}">See Listings</a>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="back_img">
                        <figure><img src="{{ asset('interial/images/img.jpg') }}" alt="Interior"></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Contact / footer --}}
    <footer>
        <div class="footer" id="contact">
            <div class="container">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="cont">
                            <h3>Contact</h3>
                            <p>Email: your-email@example.com<br>Phone: 0000000000</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Real Estate') }}. Template: <a href="https://html.design/">Free HTML Templates</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('interial/js/jquery.min.js') }}"></script>
    <script src="{{ asset('interial/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>