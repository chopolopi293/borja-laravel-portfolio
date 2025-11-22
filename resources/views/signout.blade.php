@extends('layout')

@section('content')

<div class="d-flex justify-content-center">
    <div class="card p-5 bg-dark border-secondary text-center reveal" style="max-width: 450px; width: 100%;">

        <h2 class="mb-3">Sign Out</h2>
        <p class="mb-4 text-light-50">
            Are you sure you want to sign out of your account?
        </p>

        <form method="POST" action="/signout">
            @csrf
            <button class="btn btn-danger w-100 mb-2">Yes, Sign Out</button>
        </form>

        <a href="/" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </div>
</div>

@endsection
