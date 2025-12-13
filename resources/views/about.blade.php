@extends('layout')

@section('content')
<div class="container py-5">

    {!! optional(App\Models\Page::where('name','about')->first())->content !!}

</div>
@endsection
