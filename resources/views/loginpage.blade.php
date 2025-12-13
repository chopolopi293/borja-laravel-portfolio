@extends('layout')

@section('content')
<div class="d-flex justify-content-center">
    <div class="card p-5 bg-dark border-secondary text-center" style="max-width:400px; width:100%;">
        <div class="mb-4 text-light">LOGIN</div>

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3 text-start">
                <label for="email" class="form-label text-light">email</label>
                <input type="email" name="email" id="email" class="form-control bg-dark text-light border-secondary">
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label text-light">password</label>
                <input type="password" name="password" id="password" class="form-control bg-dark text-light border-secondary">
            </div>

            <button class="btn btn-primary w-100 mb-3">Login</button>
        </form>

        <a href="/register" class="text-light">Create an account</a>
    </div>
</div>

@endsection
