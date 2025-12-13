<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: "Poppins", sans-serif;
        }

        /* Fade in main content */
        #main-content {
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }

        .navbar {
            background: #1e1e1e !important;
            padding: 15px 20px;
            border-bottom: 1px solid #333;
        }
        .nav-link {
            color: #bbb !important;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: #fff !important;
            transform: translateY(-2px);
        }
        button.nav-link {
            border: none;
            background: transparent;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark animate__animated animate__fadeInDown">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">My Portfolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @if(!request()->routeIs('login') && !request()->routeIs('register'))
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/work">Work</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                @endif

                @guest
                    <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                @endguest

                @auth
                    @if(strtolower(auth()->user()->role) === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="nav-link">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div id="main-content" class="container py-5">
    @yield('content')
</div>

<footer class="text-center mt-5">
    © {{ date('Y') }} My Portfolio — Built with Laravel + Bootstrap
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Fade-in main content safely for all pages
    window.addEventListener("load", () => {
        const mainContent = document.getElementById("main-content");
        if (mainContent) {
            mainContent.style.opacity = 1;
        }
    });
</script>

@yield('scripts')
</body>
</html>
