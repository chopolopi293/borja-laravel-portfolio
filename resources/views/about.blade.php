@extends('layout')

@section('content')
<h2 class="mb-4 reveal">About Me</h2>

<div class="row align-items-center">
    <div class="col-md-4 reveal-left">
        <img src="/images/profile.jpg" class="img-fluid rounded shadow">
    </div>

    <div class="col-md-8 reveal-right">
        <p class="fs-5">I am a passionate developer focused on creating clean and functional applications.</p>

        <ul class="list-group">
            <li class="list-group-item bg-dark text-light border-secondary">💼 Experience: 2+ years coding</li>
            <li class="list-group-item bg-dark text-light border-secondary">🛠 Skills: HTML, CSS, JS, Laravel</li>
            <li class="list-group-item bg-dark text-light border-secondary">🎯 Goal: Become a full-stack developer</li>
        </ul>
    </div>
</div>
@endsection
