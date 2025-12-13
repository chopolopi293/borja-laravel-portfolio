@extends('layout')

@section('content')
<div class="container py-5">

    {{-- Fully editable WORK content --}}
    {!! optional(App\Models\Page::where('name','work')->first())->content !!}

</div>
@endsection
