<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Beranda')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}" type="text/css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #a0d0f2;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold fs-2" href="{{ url('/') }}">Aplikasi Pegawai</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('divisions') }}">Bagian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('employees') }}">Employee</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-2">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('bootstrap\js\bootstrap.bundle.min.js') }}"></script>
</body>

</html>
