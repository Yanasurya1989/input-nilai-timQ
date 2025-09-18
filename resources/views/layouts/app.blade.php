<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Quran')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    {{-- Navbar hanya tampil jika bukan halaman login/register --}}
    @if (!in_array(Route::currentRouteName(), ['login', 'register']))
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/dashboard') }}">Aplikasi Quran</a>
                <div class="d-flex">
                    @auth
                        <span class="text-white me-3">Halo, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-danger">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-light me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-success">Register</a>
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    <div class="container mt-4">
        @yield('content')
    </div>
    @stack('scripts')
</body>

</html>
