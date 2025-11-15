@extends('layout')

@section('content')
<h2 class="mb-4">Contact Me</h2>

<form class="card p-4 shadow-lg bg-dark border-secondary" method="POST" action="/contact">
@csrf
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control bg-dark text-light border-secondary">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control bg-dark text-light border-secondary">
    </div>

    <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" rows="4" class="form-control bg-dark text-light border-secondary"></textarea>
    </div>

    <button class="btn btn-primary">Send Message</button>
</form>
@endsection
