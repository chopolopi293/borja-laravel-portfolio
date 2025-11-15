@extends('layout')

@section('content')
<h2 class="mb-4">My Projects</h2>

<div class="row">
    @foreach($projects as $p)
    <div class="col-md-4 mb-4">
        <div class="card p-2 shadow">
            <img src="{{ $p['image'] }}" class="card-img-top rounded">
            <div class="card-body">
                <h5 class="card-title">{{ $p['title'] }}</h5>
                <p class="card-text">{{ $p['description'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
