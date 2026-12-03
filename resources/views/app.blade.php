<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>KelapaPOS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-success">

<div class="container-fluid">

<span class="navbar-brand">

🥥 KelapaPOS

</span>

<div>

{{ Auth::user()->nama }}

|

{{ ucfirst(Auth::user()->role) }}

|

<a href="/logout" class="btn btn-light btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 bg-light" style="min-height:100vh">

<h5 class="mt-3">

MENU

</h5>

<hr>

<a href="/dashboard" class="btn btn-success w-100 mb-2">

Dashboard

</a>

@if(Auth::user()->role=='admin')

<a href="/kategori" class="btn btn-outline-success w-100 mb-2">

Kategori

</a>

<a href="/menu" class="btn btn-outline-success w-100 mb-2">

Menu

</a>

<a href="/users" class="btn btn-outline-success w-100 mb-2">

User

</a>

<a href="/laporan" class="btn btn-outline-success w-100 mb-2">

Laporan

</a>

@endif

<a href="/transaksi" class="btn btn-outline-success w-100 mb-2">

Transaksi

</a>

</div>

<div class="col-md-10 mt-4">

@yield('content')

</div>

</div>

</div>

</body>

</html>