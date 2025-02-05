@extends('website.layout.app')

@section('content')
    <section id="features" class="features section">
        <div class="container">
            {!! $about?->value !!}
        </div>
    </section>
@endsection
