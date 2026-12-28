<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f3f6fa; color: #14213d; font-family: 'Source Sans 3', sans-serif; font-size: 1.05rem; }
        h1, h2, .navbar-brand { font-family: 'Bricolage Grotesque', sans-serif; }
        .top { background: #14213d; border-bottom: 5px solid #f2a900; }
        .btn { border-radius: 8px; font-weight: 600; }
        .btn-primary { background: #14213d; border-color: #14213d; }
        .btn-primary:hover { background: #27406f; border-color: #27406f; }
        .btn-accent { background: #f2a900; border-color: #f2a900; color: #14213d; }
        .btn-accent:hover { background: #ffbf2e; color: #14213d; }
        .form-control, .form-select { border-radius: 8px; padding: .65rem .9rem; }
        .hero { border-left: 8px solid #f2a900; padding-left: 1rem; }
        .post { background: #fff; border: 1px solid #dbe3ee; border-radius: 12px; border-top: 5px solid #14213d; }
        .post:hover { border-top-color: #f2a900; }
        .post h2 a { color: #14213d; text-decoration: none; }
        .post h2 a:hover { text-decoration: underline; }
        .tag { background: #fff1cc; border-radius: 6px; padding: .15rem .55rem; font-size: .85rem; font-weight: 600; }
        .list-group-item, .alert { border-radius: 8px; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark top py-3">
    <div class="container flex-wrap gap-2" style="max-width: 960px">
        <a class="navbar-brand fs-3" href="{{ route('home') }}">Campus Blog</a>
        <div class="d-flex gap-2">
            @auth
                <a class="btn btn-accent btn-sm" href="{{ route('posts.create') }}">New post</a>
                <a class="btn btn-outline-light btn-sm" href="{{ route('posts.mine') }}">My posts</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Log out</button></form>
            @else
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Log in</a>
                <a class="btn btn-accent btn-sm" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container py-4" style="max-width: 960px">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
<footer class="text-center text-muted small py-4">Campus Blog, TAU-SEN 305</footer>
</body>
</html>
