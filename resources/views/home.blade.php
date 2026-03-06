<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candlekeep Bookstore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDrpNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body {
            background-color: #f4eee4; /* warm parchment */
        }

        .navbar-earth {
            background-color: #4a3426; /* deep brown */
        }

        .hero-earth {
            background: radial-gradient(circle at top left, #d3b58f, #8c5a3c);
            color: #fdf8ee;
        }

        .card {
            border: 1px solid #e0d4c3;
        }

        .btn-earth {
            background-color: #8c5a3c;
            border-color: #8c5a3c;
            color: #fdf8ee;
        }

        .btn-earth:hover {
            background-color: #6f4530;
            border-color: #6f4530;
            color: #fdf8ee;
        }

        footer.footer-earth {
            background-color: #4a3426;
            color: #fdf8ee;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-earth">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Candlekeep Bookstore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                </li>
                @if (Route::has('login'))
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                @endif
            </ul>
        </div>
    </div>
</nav>

<header class="py-5 hero-earth">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Welcome to Candlekeep Bookstore</h1>
        <p class="lead mb-0">Browse our latest books and start building your library.</p>
    </div>
</header>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4">Featured Books</h2>

        @if ($products->isEmpty())
            <div class="alert alert-info">
                No products yet. Once you add books in the admin, they will appear here.
            </div>
        @else
            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->title }}</h5>
                                <p class="card-text text-muted small mb-2">
                                    {{ optional($product->category)->name ?? 'Uncategorized' }}
                                </p>
                                <p class="fw-bold mb-3">₱{{ number_format($product->price, 2) }}</p>
                                <p class="card-text small text-truncate">
                                    {{ $product->description }}
                                </p>
                                <div class="mt-auto">
                                    <button class="btn btn-sm btn-earth w-100" disabled>
                                        View details (to be implemented)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</main>

<footer class="py-4 footer-earth mt-5">
    <div class="container text-center">
        <small>&copy; {{ date('Y') }} Candlekeep Bookstore. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>

