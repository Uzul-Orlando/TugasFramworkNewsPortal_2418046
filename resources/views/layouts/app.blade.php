<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>News Portal</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="{{ asset('css/style.css') }}">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="/">
News Portal
</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="/">Home</a>
</li>

</li>

<li class="nav-item">
<a class="nav-link" href="/admin">Login</a>
</li>

</ul>

</div>

</div>

</nav>

<header class="py-5 bg-light border-bottom">

<div class="container text-center">

<h1 class="fw-bold">Simple News</h1>

<p class="lead">
    Simple News adalah situs berita terpercaya yang menyajikan informasi terkini, mendalam, dan akurat tentang berbagai topik, mulai dari politik, ekonomi, teknologi, hingga hiburan. Kami berkomitmen untuk memberikan berita yang objektif dan relevan kepada pembaca kami, dengan tim jurnalis profesional yang berdedikasi untuk menyajikan fakta dengan integritas tinggi.
</p>

</div>

</header>

<div class="container mt-4">

@yield('content')

</div>

<footer class="py-4 bg-dark mt-5">

<div class="container text-center text-white">

Copyright © {{ date('Y') }}

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>