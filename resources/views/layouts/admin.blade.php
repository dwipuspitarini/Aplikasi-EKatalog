<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | CV. Berkah Hardiani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .product-img {
    height: 220px;
    width: 100%;
    object-fit: cover;
    }
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold"
            href="{{ auth()->check() ? route('admin.home') : route('home') }}">
            CV. Berkah Hardiani
        </a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                @auth
                <a class="nav-link" href="{{ route('products.index') }}">Produk</a>
                @endauth
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('akun') }}">Akun</a>
            </li>
        </ul>
        <form class="d-flex me-3" method="GET" action="{{ route('home') }}">
                <input class="form-control me-2" type="search" name="search"
                       placeholder="Cari produk..." value="{{ request('search') }}">
                <button class="btn btn-outline-success">Search</button>
            </form>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
