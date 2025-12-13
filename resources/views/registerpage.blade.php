@extends('layout')

@section('content')

{{-- Error Messages --}}
@if ($errors->any())
    <div class="alert alert-danger text-start">
        @foreach ($errors->all() as $error)
            <p class="mb-0">{{ $error }}</p>
        @endforeach
    </div>
@endif


<div class="d-flex justify-content-center">
    <div class="card p-5 bg-dark border-secondary text-center" style="max-width:400px; width:100%;">
        <div class="mb-4 text-light">REGISTER</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="name" class="form-label text-light">name</label>
                <input type="text" id="name" name="name" class="form-control bg-dark text-light border-secondary" value="{{ old('name') }}">
            </div>

            <div class="mb-3 text-start">
                 <label for="email" class="form-label text-light">email</label>
                 <input type="email" id="email" name="email" class="form-control bg-dark text-light border-secondary" value="{{ old('email') }}">
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label text-light">password</label>
                <input type="password" id="password" name="password" class="form-control bg-dark text-light border-secondary">
            </div>

            <div class="mb-3 text-start">
                <label for="password_confirmation" class="form-label text-light">confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control bg-dark text-light border-secondary">
            </div>


            <button class="btn btn-success w-100">Create Account</button>
        </form>

        <a href="/login" class="text-light mt-3 d-block">Already have an account?</a>
    </div>
</div>

@endsection
