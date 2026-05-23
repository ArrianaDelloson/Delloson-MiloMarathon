<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delloson - Milo Marathon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body { background-color: #f0f7f0; }
    .navbar { background-color: #1a5c2a !important; }
    .navbar-brand, .nav-link { color: #ffffff !important; }
    .btn-primary { background-color: #1a5c2a; border-color: #1a5c2a; }
    .btn-primary:hover { background-color: #144a22; border-color: #144a22; }
    .card-header.bg-danger { background-color: #1a5c2a !important; }
    .btn-danger { background-color: #1a5c2a !important; border-color: #1a5c2a !important; }
    .btn-danger:hover { background-color: #144a22 !important; }
    h5.text-danger { color: #1a5c2a !important; }
    .badge.bg-danger { background-color: #1a5c2a !important; }
    .table-dark { background-color: #1a5c2a !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🏃 Milo Marathon</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('registrations.index') }}">Participants</a>
            <a class="nav-link" href="{{ route('register') }}">Register</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>