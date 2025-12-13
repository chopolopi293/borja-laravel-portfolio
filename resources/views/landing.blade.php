@extends('layout')

@section('content')
<div class="container py-5 text-center">

    {{-- Editable HOME page content --}}
    {!! optional(App\Models\Page::where('name','home')->first())->content !!}

</div>
@endsection
