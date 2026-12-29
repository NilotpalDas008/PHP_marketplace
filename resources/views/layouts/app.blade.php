<!DOCTYPE html>
<html lang="en">
    <style>
    body { min-height: 100vh; display: flex; flex-direction: column; }
    main { flex: 1; }
    .navbar { background: linear-gradient(90deg, #0f766e, #134e4a) !important; box-shadow: 0 2px 8px #0002; }
    .navbar-brand { font-weight: 700; font-size: 1.4rem; }
    h3 { font-weight: 700; }
    .card, .list-group { border: 0; border-radius: 14px; box-shadow: 0 4px 14px #0000000f; }
    .row .card { transition: transform .2s, box-shadow .2s; }
    .row .card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px #0000001f; }
    .card-body { padding: 1.5rem; }
    .h4, .h6 { color: #0f766e; font-weight: 700; }
    main form.col-md-5, main form.col-lg-7 { background: #fff; padding: 2rem; border-radius: 14px; box-shadow: 0 4px 14px #00000014; }
    .btn { border-radius: 8px; }
    .btn-dark { background: #0f766e; border-color: #0f766e; }
    .btn-dark:hover { background: #115e59; border-color: #115e59; }
    .btn-outline-dark { color: #0f766e; border-color: #0f766e; }
    .btn-outline-dark:hover { background: #0f766e; border-color: #0f766e; }
    .form-control, .form-select { border-radius: 8px; padding: .6rem .8rem; }
    .hero { background: linear-gradient(120deg, #0f766e, #14b8a6); color: #fff; border-radius: 16px; }
</style>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container gap-2">
        <a class="navbar-brand" href="{{ route('home') }}">Marketplace</a>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a class="btn btn-warning btn-sm" href="{{ route('listings.create') }}">Add Listing</a>
                <a class="btn btn-outline-light btn-sm" href="{{ route('listings.mine') }}">My Listings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>
<footer class="bg-dark text-white-50 text-center small py-3">
</footer>
</body>
</html>