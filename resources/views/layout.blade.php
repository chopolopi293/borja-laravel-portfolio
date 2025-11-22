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
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        body.loaded { opacity: 1; }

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
        .card {
            background: #1f1f1f;
            color: #e0e0e0;
            border: 1px solid #333;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }
        footer {
            margin-top: 60px;
            padding: 20px;
            text-align: center;
        }
        .typing {
            display: inline-block;
            border-right: 2px solid #fff;
            white-space: nowrap;
            overflow: hidden;
            animation: typing 3s steps(30) forwards, blink .7s infinite;
        }
        @keyframes typing { from { width: 0 } to { width: 100% } }
        @keyframes blink { 50% { border-color: transparent } }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark animate__animated animate__fadeInDown">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">My Portfolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/work">Work</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>

                @guest
                    <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                @endguest

                @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="nav-link btn btn-link p-0" style="color: #bbb;">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


<div class="container py-5">
    @yield('content')
</div>


<footer>
    © {{ date('Y') }} My Portfolio — Built with Laravel + Bootstrap
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    window.addEventListener("load", () => {
        document.body.classList.add("loaded");
    });

    ScrollReveal().reveal('.reveal', {
        distance: '40px',
        origin: 'bottom',
        duration: 900,
        interval: 150,
        easing: 'ease-in-out'
    });

    ScrollReveal().reveal('.reveal-left', {
        distance: '60px',
        origin: 'left',
        duration: 1000,
        delay: 200
    });

    ScrollReveal().reveal('.reveal-right', {
        distance: '60px',
        origin: 'right',
        duration: 1000,
        delay: 200
    });
</script>
</body>
</html>
