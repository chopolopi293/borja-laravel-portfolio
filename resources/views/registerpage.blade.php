@extends('layout')

@section('content')

<div class="d-flex justify-content-center">
    <div class="card p-5 bg-dark border-secondary text-center" style="max-width:400px; width:100%;">
        <h2 class="mb-4">Register</h2>

        <form method="POST" action="/register">
            @csrf

            <div class="mb-3 text-start">
                <label>Name</label>
                <input type="text" name="name" class="form-control bg-dark text-light border-secondary">
            </div>

            <div class="mb-3 text-start">
                <label>Email</label>
                <input type="email" name="email" class="form-control bg-dark text-light border-secondary">
            </div>

            <div class="mb-3 text-start">
                <label>Password</label>
                <input type="password" name="password" class="form-control bg-dark text-light border-secondary">
            </div>

            <button class="btn btn-success w-100">Create Account</button>
        </form>

        <a href="/login" class="text-light mt-3">Already have an account?</a>
    </div>
</div>

@endsection
