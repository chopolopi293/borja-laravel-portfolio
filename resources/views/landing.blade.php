@extends('layout')

@section('content')
<div class="text-center py-5 reveal">

    <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInUp">
        Welcome to My Portfolio
    </h1>

    <h3 class="typing mb-3">
        Full-Stack Developer • Designer • Creator
    </h3>

    <p class="lead animate__animated animate__fadeIn animate__delay-1s">
        Explore my work, skills, and experience.
    </p>

    <a href="/work"
       class="btn btn-primary btn-lg mt-4 animate__animated animate__pulse animate__infinite">
        View My Work
    </a>

    @guest
    <div class="mt-5">
        <a href="/login" class="btn btn-outline-primary px-4 me-2">Login</a>
        <a href="/register" class="btn btn-outline-success px-4">Register</a>
    </div>
    @endguest

</div>
@endsection
s
