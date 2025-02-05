@extends('website.layout.app')

@section('content')
    <section id="features" class="features section">
        <div class="container">
            {!! $privacyPolicy?->value !!}
        </div>
    </section>
@endsection
