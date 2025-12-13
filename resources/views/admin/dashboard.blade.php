@extends('layout')

@section('content')
<div class="container py-5">
    <h1>Admin Dashboard</h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Main pages buttons --}}
    <div class="mb-5">
        <a href="{{ route('admin.pages.edit', 'home') }}" class="btn btn-primary me-2">Edit Home</a>
        <a href="{{ route('admin.pages.edit', 'about') }}" class="btn btn-secondary me-2">Edit About</a>
        <a href="{{ route('admin.pages.edit', 'work') }}" class="btn btn-info me-2">Edit Work</a>
    </div>

    {{-- Other pages list --}}
    @php
        $mainPages = ['home', 'about', 'work'];
        $otherPages = $pages->reject(fn($p) => in_array(strtolower($p->name), $mainPages));
    @endphp

    @if($otherPages->count())
        <h4>Other Pages</h4>
        <ul>
            @foreach($otherPages as $p)
                <li>
                    {{ ucfirst($p->name) }} —
                    <a href="{{ route('admin.pages.edit', $p->name) }}">Edit</a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
